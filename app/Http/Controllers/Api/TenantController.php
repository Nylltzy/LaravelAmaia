<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TenantRecordRequest;
use App\Models\Lease;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\UnitOwnerAssignment;
use App\Support\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TenantController extends Controller
{
    public function index(): JsonResponse
    {
        $tenants = Tenant::query()
            ->with(['leases' => fn ($query) => $query->latest('contract_start')])
            ->latest()
            ->get();

        return response()->json($tenants->map(fn (Tenant $tenant): array => $this->transformTenant($tenant))->values());
    }

    public function store(TenantRecordRequest $request): JsonResponse
    {
        $tenant = DB::transaction(function () use ($request): Tenant {
            $tenant = new Tenant;
            $this->persistTenant($tenant, $request->validated(), $request->user()?->id);

            return $tenant;
        });

        ActivityLogger::log(
            'tenant_created',
            'Tenant record added',
            sprintf(
                '%s was added to %s.',
                $this->tenantName($tenant),
                ActivityLogger::locationLabel($tenant->tower, $tenant->unit_label) ?? 'the tenant registry'
            ),
            $request->user(),
            $tenant
        );

        return response()->json($this->transformTenant($tenant), 201);
    }

    public function update(TenantRecordRequest $request, Tenant $tenant): JsonResponse
    {
        $tenant = DB::transaction(function () use ($request, $tenant): Tenant {
            $this->persistTenant($tenant, $request->validated(), $request->user()?->id);

            return $tenant;
        });

        ActivityLogger::log(
            'tenant_updated',
            'Tenant record updated',
            sprintf(
                '%s was updated in %s.',
                $this->tenantName($tenant),
                ActivityLogger::locationLabel($tenant->tower, $tenant->unit_label) ?? 'the tenant registry'
            ),
            $request->user(),
            $tenant
        );

        return response()->json($this->transformTenant($tenant));
    }

    public function destroy(Tenant $tenant): JsonResponse
    {
        $tenantName = $this->tenantName($tenant);
        $residentLabel = ActivityLogger::locationLabel($tenant->tower, $tenant->unit_label) ?? 'the tenant registry';

        $tenant->leases()->where('is_active', true)->update(['is_active' => false]);
        $tenant->delete();

        ActivityLogger::log(
            'tenant_deleted',
            'Tenant record deleted',
            sprintf('%s was removed from %s.', $tenantName, $residentLabel),
            auth()->user(),
            $tenant
        );

        return response()->json(['message' => 'Tenant record deleted.']);
    }

    private function persistTenant(Tenant $tenant, array $data, ?int $userId): void
    {
        $normalizedTower = $this->normalizeTower($data['tower'] ?? null);

        $tenantData = [
            'unit_label' => $data['unit'] ?? null,
            'tower' => $normalizedTower,
            'parking' => $data['parking'] ?? null,
            'title' => $data['title'] ?? null,
            'first_name' => $data['first'] ?? null,
            'middle_name' => $data['middle'] ?? null,
            'last_name' => $data['last'] ?? null,
            'birthdate' => $data['birth'] ?? null,
            'civil_status' => $data['civil'] ?? null,
            'nationality' => $data['nationality'] ?? null,
            'acr_no' => $data['acr'] ?? null,
            'company_name' => $data['company'] ?? null,
            'profession' => $data['profession'] ?? null,
            'tin' => $data['tin'] ?? null,
            'permanent_address' => $data['permanent'] ?? null,
            'mailing_address' => $data['mailing'] ?? null,
            'mobile_phone' => $data['mobile'] ?? null,
            'home_phone' => $data['home'] ?? null,
            'work_phone' => $data['work'] ?? null,
            'email_personal' => $data['emailPersonal'] ?? null,
            'email_work' => $data['emailWork'] ?? null,
            'hobbies' => $data['hobbies'] ?? null,
            'sports' => $data['sports'] ?? null,
        ];

        if ($this->tenantsHaveColumn('lease_type')) {
            $tenantData['lease_type'] = $data['leaseType'] ?? null;
        }

        $tenantData['spouse_data'] = [
            'title' => $data['spouseTitle'] ?? null,
            'last_name' => $data['spouseLast'] ?? null,
            'first_name' => $data['spouseFirst'] ?? null,
            'middle_name' => $data['spouseMiddle'] ?? null,
            'birthdate' => $data['spouseBirth'] ?? null,
            'gender' => $data['spouseGender'] ?? null,
            'civil_status' => $data['spouseCivil'] ?? null,
            'nationality' => $data['spouseNationality'] ?? null,
            'company_name' => $data['spouseCompany'] ?? null,
            'profession' => $data['spouseProfession'] ?? null,
            'tin' => $data['spouseTIN'] ?? null,
            'mobile_phone' => $data['spouseMobile'] ?? null,
            'home_phone' => $data['spouseHome'] ?? null,
            'work_phone' => $data['spouseWork'] ?? null,
            'email_personal' => $data['spouseEmailPersonal'] ?? null,
            'email_work' => $data['spouseEmailWork'] ?? null,
            'hobbies' => $data['spouseHobbies'] ?? null,
            'sports' => $data['spouseSports'] ?? null,
        ];

        $tenantData['kids'] = $this->parsePipeRows($data['kids'] ?? '', ['name', 'gender', 'age', 'birthdate', 'grade']);
        $tenantData['relatives'] = $this->parsePipeRows($data['relatives'] ?? '', ['name', 'age', 'relation']);
        $tenantData['helpers'] = $this->parsePipeRows($data['helpers'] ?? '', ['name', 'position', 'stayin', 'stayout', 'dayoff']);
        $tenantData['special_needs'] = $this->parsePipeRows($data['needs'] ?? '', ['name', 'pwd', 'others', 'description']);
        $tenantData['vehicles'] = $this->parsePipeRows($data['vehicles'] ?? '', ['type', 'brand', 'model', 'color', 'plate']);
        $tenantData['emergency_contacts'] = $this->buildEmergencyContacts($data);
        $tenantData['updated_by'] = $userId;

        $tenant->fill($tenantData);

        if (! $tenant->exists) {
            $tenant->created_by = $userId;
        }

        $tenant->save();

        $data['tower'] = $normalizedTower;

        $this->syncLease($tenant, $data, $userId);

        $tenant->load(['leases' => fn ($query) => $query->latest('contract_start')]);
    }

    private function syncLease(Tenant $tenant, array $data, ?int $userId): void
    {
        if (empty($data['contractStart']) || empty($data['contractEnd'])) {
            return;
        }

        $unitId = $this->resolveUnitId($data['tower'] ?? null, $data['unit'] ?? null);
        if ($unitId === null) {
            return;
        }

        $activeLease = $tenant->leases()->where('is_active', true)->latest('contract_start')->first();
        $lease = $activeLease ?? new Lease;
        $lease->fill([
            'unit_id' => $unitId,
            'tenant_id' => $tenant->id,
            'contract_start' => $data['contractStart'],
            'contract_end' => $data['contractEnd'],
            'is_active' => true,
            'updated_by' => $userId,
        ]);

        if (! $lease->exists) {
            $lease->created_by = $userId;
        }

        $lease->save();

        if ($this->unitsHaveColumn('status')) {
            Unit::query()->whereKey($unitId)->update(['status' => 'Occupied']);
        }
    }

    private function transformTenant(Tenant $tenant): array
    {
        $tenant->loadMissing(['leases' => fn ($query) => $query->latest('contract_start')]);

        $lease = $tenant->leases->first();
        $spouse = collect($tenant->spouse_data ?? []);
        $emergencyContacts = collect($tenant->emergency_contacts ?? []);
        $primaryEmergency = $emergencyContacts->first() ?? [];

        return [
            'id' => $tenant->id,
            'tower' => $this->normalizeTower($tenant->tower),
            'unit' => $tenant->unit_label,
            'parking' => $tenant->parking,
            'ownerName' => $this->resolveOwnerName($tenant),
            'contractStart' => optional($lease?->contract_start)->format('Y-m-d'),
            'contractEnd' => optional($lease?->contract_end)->format('Y-m-d'),
            'name' => trim(implode(' ', array_filter([$tenant->title, $tenant->first_name, $tenant->middle_name, $tenant->last_name]))),
            'date' => optional($tenant->created_at)->format('Y-m-d'),
            'title' => $tenant->title,
            'first' => $tenant->first_name,
            'middle' => $tenant->middle_name,
            'last' => $tenant->last_name,
            'birth' => optional($tenant->birthdate)->format('Y-m-d'),
            'civil' => $tenant->civil_status,
            'nationality' => $tenant->nationality,
            'acr' => $tenant->acr_no,
            'company' => $tenant->company_name,
            'profession' => $tenant->profession,
            'tin' => $tenant->tin,
            'permanent' => $tenant->permanent_address,
            'mailing' => $tenant->mailing_address,
            'mobile' => $tenant->mobile_phone,
            'home' => $tenant->home_phone,
            'work' => $tenant->work_phone,
            'emailPersonal' => $tenant->email_personal,
            'emailWork' => $tenant->email_work,
            'hobbies' => $tenant->hobbies,
            'sports' => $tenant->sports,
            'spouseTitle' => $spouse->get('title'),
            'spouseLast' => $spouse->get('last_name'),
            'spouseFirst' => $spouse->get('first_name'),
            'spouseMiddle' => $spouse->get('middle_name'),
            'spouseBirth' => $spouse->get('birthdate'),
            'spouseGender' => $spouse->get('gender'),
            'spouseCivil' => $spouse->get('civil_status'),
            'spouseNationality' => $spouse->get('nationality'),
            'spouseCompany' => $spouse->get('company_name'),
            'spouseProfession' => $spouse->get('profession'),
            'spouseTIN' => $spouse->get('tin'),
            'spouseMobile' => $spouse->get('mobile_phone'),
            'spouseHome' => $spouse->get('home_phone'),
            'spouseWork' => $spouse->get('work_phone'),
            'spouseEmailPersonal' => $spouse->get('email_personal'),
            'spouseEmailWork' => $spouse->get('email_work'),
            'spouseHobbies' => $spouse->get('hobbies'),
            'spouseSports' => $spouse->get('sports'),
            'spouse' => trim(implode(' ', array_filter([
                $spouse->get('title'),
                $spouse->get('first_name'),
                $spouse->get('middle_name'),
                $spouse->get('last_name'),
            ]))),
            'kids' => $this->stringifyRows($tenant->kids ?? [], ['name', 'gender', 'age', 'birthdate', 'grade']),
            'relatives' => $this->stringifyRows($tenant->relatives ?? [], ['name', 'age', 'relation']),
            'helpers' => $this->stringifyRows($tenant->helpers ?? [], ['name', 'position', 'stayin', 'stayout', 'dayoff']),
            'needs' => $this->stringifyRows($tenant->special_needs ?? [], ['name', 'pwd', 'others', 'description']),
            'vehicles' => $this->stringifyRows($tenant->vehicles ?? [], ['type', 'brand', 'model', 'color', 'plate']),
            'emergencyList' => $this->stringifyRows($tenant->emergency_contacts ?? [], ['name', 'relation', 'contact']),
            'emergencyName' => $primaryEmergency['name'] ?? null,
            'emergencyRelation' => $primaryEmergency['relation'] ?? null,
            'emergencyContact' => $primaryEmergency['contact'] ?? null,
            'leaseType' => $tenant->lease_type ?? ((empty($lease) || ! $lease->contract_end) ? 'Short Term' : 'Long Term'),
            'contact' => implode(' | ', array_filter([
                $primaryEmergency['name'] ?? null,
                $primaryEmergency['relation'] ?? null,
                $primaryEmergency['contact'] ?? null,
            ])),
        ];
    }

    private function resolveUnitId(?string $tower, ?string $unit): ?int
    {
        if (! $tower || ! $unit) {
            return null;
        }

        if (! $this->unitsHaveColumn('tower') || ! $this->unitsHaveColumn('unit_no')) {
            return Unit::query()->value('id') ?? Unit::query()->create([])->id;
        }

        $normalizedTower = $this->normalizeTower($tower);
        $unit = trim($unit);

        $found = Unit::query()->where('tower', $normalizedTower)->where('unit_no', $unit)->first();
        if ($found) {
            return $found->id;
        }

        return Unit::query()->create([
            'tower' => $normalizedTower,
            'unit_no' => $unit,
            'status' => 'Occupied',
        ])->id;
    }

    private function resolveOwnerName(Tenant $tenant): ?string
    {
        $unitId = $this->findUnitId($tenant->tower, $tenant->unit_label);
        if ($unitId === null) {
            return null;
        }

        $assignment = UnitOwnerAssignment::query()
            ->with(['owner' => fn ($query) => $query->withTrashed()])
            ->where('unit_id', $unitId)
            ->where('is_active', true)
            ->latest('assigned_start')
            ->first();

        if (! $assignment || ! $assignment->owner) {
            return null;
        }

        return trim(implode(' ', array_filter([
            $assignment->owner->title,
            $assignment->owner->first_name,
            $assignment->owner->middle_name,
            $assignment->owner->last_name,
        ]))) ?: null;
    }

    private function findUnitId(?string $tower, ?string $unit): ?int
    {
        if (! $tower || ! $unit || ! $this->unitsHaveColumn('tower') || ! $this->unitsHaveColumn('unit_no')) {
            return null;
        }

        return Unit::query()
            ->where('tower', $this->normalizeTower($tower))
            ->where('unit_no', trim($unit))
            ->value('id');
    }

    private function normalizeTower(?string $tower): ?string
    {
        if ($tower === null) {
            return null;
        }

        $normalized = strtolower(trim($tower));

        return match ($normalized) {
            '', null => null,
            'tower 1', '1', 'a', 'tower a' => 'Tower 1',
            'tower 2', '2', 'b', 'tower b', 'c', 'tower c' => 'Tower 2',
            default => trim($tower),
        };
    }

    private function unitsHaveColumn(string $column): bool
    {
        static $unitColumns = null;

        if ($unitColumns === null) {
            $unitColumns = Schema::getColumnListing('units');
        }

        return in_array($column, $unitColumns, true);
    }

    private function tenantsHaveColumn(string $column): bool
    {
        static $tenantColumns = null;

        if ($tenantColumns === null) {
            $tenantColumns = Schema::getColumnListing('tenants');
        }

        return in_array($column, $tenantColumns, true);
    }

    private function parsePipeRows(string $value, array $keys): array
    {
        $value = trim($value);

        if ($value === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $value) ?: [];
        $rows = [];

        foreach ($lines as $line) {
            if ($line === '') {
                continue;
            }

            $parts = array_map('trim', explode('|', $line));
            $row = [];

            foreach ($keys as $index => $key) {
                $row[$key] = $parts[$index] ?? null;
            }

            $rows[] = $row;
        }

        return $rows;
    }

    private function buildEmergencyContacts(array $data): array
    {
        $rows = $this->parsePipeRows($data['emergencyList'] ?? '', ['name', 'relation', 'contact']);

        if ($rows !== []) {
            return $rows;
        }

        $single = [
            'name' => $data['emergencyName'] ?? null,
            'relation' => $data['emergencyRelation'] ?? null,
            'contact' => $data['emergencyContact'] ?? null,
        ];

        return array_filter($single) ? [$single] : [];
    }

    private function stringifyRows(array $rows, array $keys): string
    {
        return Collection::make($rows)
            ->map(function ($row) use ($keys): string {
                return collect($keys)->map(fn (string $key): string => (string) ($row[$key] ?? ''))->implode('|');
            })
            ->implode("\n");
    }

    private function tenantName(Tenant $tenant): string
    {
        return trim(implode(' ', array_filter([
            $tenant->title,
            $tenant->first_name,
            $tenant->middle_name,
            $tenant->last_name,
        ])));
    }
}
