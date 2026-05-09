<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UnitRecordRequest;
use App\Models\Document;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\UnitOwnerAssignment;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;

class UnitController extends Controller
{
    public function index(): JsonResponse
    {
        $units = Unit::query()
            ->orderBy('tower')
            ->orderBy('unit_no')
            ->get();

        return response()->json($this->buildUnitPayloads($units)->values());
    }

    public function publicIndex(): JsonResponse
    {
        $units = Unit::query()
            ->orderBy('tower')
            ->orderBy('unit_no')
            ->get();

        return response()->json(
            $this->buildUnitPayloads($units)
                ->map(fn (array $unit): array => [
                    'tower' => $unit['tower'],
                    'unitNo' => $unit['unitNo'],
                    'status' => $unit['status'],
                    'owner' => $unit['owner'],
                ])
                ->values()
        );
    }

    public function store(UnitRecordRequest $request): JsonResponse
    {
        $unit = Unit::query()->updateOrCreate(
            [
                'tower' => trim($request->validated()['tower']),
                'unit_no' => trim($request->validated()['unit_no']),
            ],
            [
                'status' => $request->validated()['status'],
            ]
        );

        return response()->json($this->buildUnitPayloads(collect([$unit->fresh()]))->first(), 201);
    }

    public function update(UnitRecordRequest $request, Unit $unit): JsonResponse
    {
        $unit->update([
            'tower' => trim($request->validated()['tower']),
            'unit_no' => trim($request->validated()['unit_no']),
            'status' => $request->validated()['status'],
        ]);

        return response()->json($this->buildUnitPayloads(collect([$unit->fresh()]))->first());
    }

    public function destroy(Unit $unit): JsonResponse
    {
        $unit->delete();

        return response()->json(['message' => 'Unit deleted.']);
    }

    private function buildUnitPayloads(Collection $units): Collection
    {
        if ($units->isEmpty()) {
            return collect();
        }

        $towers = $units->pluck('tower')->filter()->unique()->values();
        $unitNumbers = $units->pluck('unit_no')->filter()->unique()->values();

        $ownerAssignmentsByUnit = UnitOwnerAssignment::query()
            ->with([
                'owner' => fn ($query) => $query->withTrashed(),
                'unit',
            ])
            ->where('is_active', true)
            ->whereHas('unit', function ($query) use ($towers, $unitNumbers): void {
                $query->whereIn('tower', $towers)
                    ->whereIn('unit_no', $unitNumbers);
            })
            ->latest('assigned_start')
            ->get()
            ->unique('unit_id')
            ->mapWithKeys(function (UnitOwnerAssignment $assignment): array {
                $unit = $assignment->unit;

                if (! $assignment->owner || ! $unit) {
                    return [];
                }

                return [$this->unitKey($unit->tower, $unit->unit_no) => $assignment];
            });

        $tenantsByUnit = Tenant::query()
            ->whereIn('tower', $towers)
            ->whereIn('unit_label', $unitNumbers)
            ->with(['leases' => fn ($query) => $query->latest('contract_start')])
            ->orderByDesc('id')
            ->get()
            ->unique(fn (Tenant $tenant): string => $this->unitKey($tenant->tower, $tenant->unit_label))
            ->mapWithKeys(function (Tenant $tenant): array {
                return [$this->unitKey($tenant->tower, $tenant->unit_label) => $tenant];
            });

        $documentsByUnit = Document::query()
            ->whereIn('unit_id', $units->pluck('id')->all())
            ->latest('created_at')
            ->get()
            ->groupBy('unit_id');

        return $units->map(function (Unit $unit) use ($ownerAssignmentsByUnit, $tenantsByUnit, $documentsByUnit): array {
            $key = $this->unitKey($unit->tower, $unit->unit_no);
            $ownerAssignment = $ownerAssignmentsByUnit->get($key);
            $owner = $ownerAssignment?->owner;
            $tenant = $tenantsByUnit->get($key);
            $documents = ($documentsByUnit->get($unit->id) ?? collect())
                ->map(function (Document $document): array {
                    return [
                        'title' => $document->displayTitle(),
                        'category' => strtolower($document->category ?: 'general'),
                        'type' => $document->fileType(),
                        'size' => '-',
                        'uploaded' => optional($document->created_at)->format('M d, Y'),
                    ];
                })
                ->values()
                ->all();

            $isOwnerOccupied = $ownerAssignment?->unit_use === 'owner_occupied';
            $derivedStatus = ($isOwnerOccupied || $tenant) ? 'Occupied' : 'Vacant';
            $latestLease = $tenant?->leases?->first();
            $leaseType = $tenant?->lease_type ?? ((empty($latestLease) || ! $latestLease->contract_end) ? 'Short Term' : 'Long Term');

            return [
                'id' => $unit->id,
                'tower' => $unit->tower,
                'unitNo' => $unit->unit_no,
                'status' => $derivedStatus,
                'owner' => $owner ? $this->fullName($owner->title, $owner->first_name, $owner->middle_name, $owner->last_name) : '-',
                'tenant' => $tenant ? $this->fullName($tenant->title, $tenant->first_name, $tenant->middle_name, $tenant->last_name) : '-',
                'tenantLeaseType' => $tenant ? $leaseType : null,
                'tenantContractEnd' => $tenant ? optional($latestLease?->contract_end)->format('Y-m-d') : null,
                'currentDocs' => $documents,
                'history' => [
                    'owners' => [],
                    'tenants' => [],
                ],
            ];
        });
    }

    private function fullName(?string $title, ?string $first, ?string $middle, ?string $last): string
    {
        return trim(implode(' ', array_filter([$title, $first, $middle, $last]))) ?: '-';
    }

    private function unitKey(?string $tower, ?string $unitNo): string
    {
        return sprintf('%s|%s', trim((string) $tower), trim((string) $unitNo));
    }
}
