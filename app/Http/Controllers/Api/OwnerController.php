<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OwnerRecordRequest;
use App\Models\Lease;
use App\Models\Owner;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\UnitOwnerAssignment;
use App\Support\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OwnerController extends Controller
{
    public function index(): JsonResponse
    {
        $owners = Owner::query()
            ->with(['unitAssignments' => fn ($query) => $query->latest('assigned_start')])
            ->latest()
            ->get();

        return response()->json($owners->map(fn (Owner $owner): array => $this->transformOwner($owner))->values());
    }

    public function store(OwnerRecordRequest $request): JsonResponse
    {
        $owner = DB::transaction(function () use ($request): Owner {
            $owner = new Owner;
            $this->persistOwner($owner, $request->validated(), $request->user()?->id);

            return $owner;
        });

        ActivityLogger::log(
            'owner_created',
            'Owner record added',
            sprintf(
                '%s was added to %s.',
                $this->ownerName($owner),
                ActivityLogger::locationLabel($owner->tower, $owner->unit_label) ?? 'the owner registry'
            ),
            $request->user(),
            $owner
        );

        return response()->json($this->transformOwner($owner), 201);
    }

    public function update(OwnerRecordRequest $request, Owner $owner): JsonResponse
    {
        $owner = DB::transaction(function () use ($request, $owner): Owner {
            $this->persistOwner($owner, $request->validated(), $request->user()?->id);

            return $owner;
        });

        ActivityLogger::log(
            'owner_updated',
            'Owner record updated',
            sprintf(
                '%s was updated in %s.',
                $this->ownerName($owner),
                ActivityLogger::locationLabel($owner->tower, $owner->unit_label) ?? 'the owner registry'
            ),
            $request->user(),
            $owner
        );

        return response()->json($this->transformOwner($owner));
    }

    public function destroy(Owner $owner): JsonResponse
    {
        $ownerName = $this->ownerName($owner);
        $residentLabel = ActivityLogger::locationLabel($owner->tower, $owner->unit_label) ?? 'the owner registry';

        $owner->delete();

        ActivityLogger::log(
            'owner_deleted',
            'Owner record deleted',
            sprintf('%s was removed from %s.', $ownerName, $residentLabel),
            auth()->user(),
            $owner
        );

        return response()->json(['message' => 'Owner record deleted.']);
    }

    private function persistOwner(Owner $owner, array $data, ?int $userId): void
    {
        $normalizedTower = $this->normalizeTower($data['tower'] ?? null);

        $owner->fill([
            'unit_label' => $data['unit'] ?? null,
            'tower' => $normalizedTower,
            'parking' => $data['parking'] ?? null,
            'title' => $data['title'] ?? null,
            'first_name' => $data['first'] ?? null,
            'middle_name' => $data['middle'] ?? null,
            'last_name' => $data['last'] ?? null,
            'birthdate' => $data['birth'] ?? null,
            'gender' => $data['gender'] ?? null,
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
            'spouse_data' => [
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
            ],
            'kids' => $this->parsePipeRows($data['kids'] ?? '', ['name', 'gender', 'age', 'birthdate', 'grade']),
            'relatives' => $this->parsePipeRows($data['relatives'] ?? '', ['name', 'age', 'relation']),
            'helpers' => $this->parsePipeRows($data['helpers'] ?? '', ['name', 'position', 'stayin', 'stayout', 'dayoff']),
            'special_needs' => $this->parsePipeRows($data['needs'] ?? '', ['name', 'pwd', 'others', 'description']),
            'vehicles' => $this->parsePipeRows($data['vehicles'] ?? '', ['type', 'brand', 'model', 'color', 'plate']),
            'emergency_contacts' => $this->buildEmergencyContacts($data),
            'updated_by' => $userId,
        ]);

        if (! $owner->exists) {
            $owner->created_by = $userId;
        }

        $owner->save();

        $data['tower'] = $normalizedTower;

        $this->syncOwnerAssignment($owner, $data, $userId);

        $owner->load(['unitAssignments' => fn ($query) => $query->latest('assigned_start')]);
    }

    private function syncOwnerAssignment(Owner $owner, array $data, ?int $userId): void
    {
        $isHistoricalOwner = filter_var($data['isHistoricalOwner'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $unitId = $this->resolveUnitId($data['tower'] ?? null, $data['unit'] ?? null);
        $activeAssignment = $owner->unitAssignments()->where('is_active', true)->latest('assigned_start')->first();

        if ($unitId === null) {
            if ($activeAssignment) {
                $activeAssignment->forceFill([
                    'is_active' => false,
                    'updated_by' => $userId,
                ])->save();
            }

            return;
        }

        $assignment = $activeAssignment ?? new UnitOwnerAssignment;
        $assignment->fill([
            'unit_id' => $unitId,
            'owner_id' => $owner->id,
            'assigned_start' => $data['contractStart'] ?? $assignment->assigned_start ?? now()->toDateString(),
            'assigned_end' => $data['contractEnd'] ?? null,
            'is_active' => ! $isHistoricalOwner,
            'unit_use' => $data['unitUse'] ?? 'owner_occupied',
            'updated_by' => $userId,
        ]);

        if (! $assignment->exists) {
            $assignment->created_by = $userId;
        }

        $assignment->save();
    }

    private function transformOwner(Owner $owner): array
    {
        $owner->loadMissing(['unitAssignments' => fn ($query) => $query->latest('assigned_start')]);

        $assignment = $owner->unitAssignments->first();
        $spouse = collect($owner->spouse_data ?? []);
        $emergencyContacts = collect($owner->emergency_contacts ?? []);
        $primaryEmergency = $emergencyContacts->first() ?? [];
        $currentTenantName = $this->resolveCurrentTenantName($owner, $assignment);

        return [
            'id' => $owner->id,
            'tower' => $this->normalizeTower($owner->tower),
            'unit' => $owner->unit_label,
            'parking' => $owner->parking,
            'contractStart' => optional($assignment?->assigned_start)->format('Y-m-d'),
            'contractEnd' => optional($assignment?->assigned_end)->format('Y-m-d'),
            'unitUse' => $assignment?->unit_use ?? 'owner_occupied',
            'name' => trim(implode(' ', array_filter([$owner->title, $owner->first_name, $owner->middle_name, $owner->last_name]))),
            'date' => optional($owner->created_at)->format('Y-m-d'),
            'title' => $owner->title,
            'first' => $owner->first_name,
            'middle' => $owner->middle_name,
            'last' => $owner->last_name,
            'birth' => optional($owner->birthdate)->format('Y-m-d'),
            'gender' => $owner->gender,
            'civil' => $owner->civil_status,
            'nationality' => $owner->nationality,
            'acr' => $owner->acr_no,
            'company' => $owner->company_name,
            'profession' => $owner->profession,
            'tin' => $owner->tin,
            'permanent' => $owner->permanent_address,
            'mailing' => $owner->mailing_address,
            'mobile' => $owner->mobile_phone,
            'home' => $owner->home_phone,
            'work' => $owner->work_phone,
            'currentTenantName' => $currentTenantName,
            'emailPersonal' => $owner->email_personal,
            'emailWork' => $owner->email_work,
            'hobbies' => $owner->hobbies,
            'sports' => $owner->sports,
            'isHistoricalOwner' => ! ($assignment?->is_active ?? true),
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
            'kids' => $this->stringifyRows($owner->kids ?? [], ['name', 'gender', 'age', 'birthdate', 'grade']),
            'relatives' => $this->stringifyRows($owner->relatives ?? [], ['name', 'age', 'relation']),
            'helpers' => $this->stringifyRows($owner->helpers ?? [], ['name', 'position', 'stayin', 'stayout', 'dayoff']),
            'needs' => $this->stringifyRows($owner->special_needs ?? [], ['name', 'pwd', 'others', 'description']),
            'vehicles' => $this->stringifyRows($owner->vehicles ?? [], ['type', 'brand', 'model', 'color', 'plate']),
            'emergencyList' => $this->stringifyRows($owner->emergency_contacts ?? [], ['name', 'relation', 'contact']),
            'emergencyName' => $primaryEmergency['name'] ?? null,
            'emergencyRelation' => $primaryEmergency['relation'] ?? null,
            'emergencyContact' => $primaryEmergency['contact'] ?? null,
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
            'status' => 'Vacant',
        ])->id;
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

    private function resolveCurrentTenantName(Owner $owner, ?UnitOwnerAssignment $assignment): ?string
    {
        $lease = null;

        if ($assignment?->unit_id) {
            $lease = Lease::query()
                ->with(['tenant' => fn ($query) => $query->withTrashed()])
                ->where('unit_id', $assignment->unit_id)
                ->where('is_active', true)
                ->where(function ($query): void {
                    $query->whereNull('contract_end')
                        ->orWhereDate('contract_end', '>=', now()->startOfDay());
                })
                ->latest('contract_start')
                ->first();
        }

        if ($lease?->tenant) {
            return trim(implode(' ', array_filter([
                $lease->tenant->title,
                $lease->tenant->first_name,
                $lease->tenant->middle_name,
                $lease->tenant->last_name,
            ]))) ?: null;
        }

        if (! $owner->tower || ! $owner->unit_label) {
            return null;
        }

        $tenant = Tenant::query()
            ->with(['leases' => fn ($query) => $query->latest('contract_start')])
            ->where('tower', $this->normalizeTower($owner->tower))
            ->where('unit_label', trim($owner->unit_label))
            ->latest('id')
            ->first();

        if (! $tenant) {
            return null;
        }

        $latestLease = $tenant->leases->first();
        if ($latestLease && $latestLease->contract_end && $latestLease->contract_end->isBefore(now()->startOfDay())) {
            return null;
        }

        return trim(implode(' ', array_filter([
            $tenant->title,
            $tenant->first_name,
            $tenant->middle_name,
            $tenant->last_name,
        ]))) ?: null;
    }

    private function unitsHaveColumn(string $column): bool
    {
        static $unitColumns = null;

        if ($unitColumns === null) {
            $unitColumns = Schema::getColumnListing('units');
        }

        return in_array($column, $unitColumns, true);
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

    private function ownerName(Owner $owner): string
    {
        return trim(implode(' ', array_filter([
            $owner->title,
            $owner->first_name,
            $owner->middle_name,
            $owner->last_name,
        ])));
    }
}
