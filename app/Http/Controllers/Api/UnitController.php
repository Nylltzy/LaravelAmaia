<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UnitRecordRequest;
use App\Models\Document;
use App\Models\Owner;
use App\Models\Tenant;
use App\Models\Unit;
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

        $ownersByUnit = Owner::query()
            ->whereIn('tower', $towers)
            ->whereIn('unit_label', $unitNumbers)
            ->orderByDesc('id')
            ->get()
            ->mapWithKeys(function (Owner $owner): array {
                return [$this->unitKey($owner->tower, $owner->unit_label) => $owner];
            });

        $tenantsByUnit = Tenant::query()
            ->whereIn('tower', $towers)
            ->whereIn('unit_label', $unitNumbers)
            ->orderByDesc('id')
            ->get()
            ->mapWithKeys(function (Tenant $tenant): array {
                return [$this->unitKey($tenant->tower, $tenant->unit_label) => $tenant];
            });

        $documentsByUnit = Document::query()
            ->whereIn('unit_id', $units->pluck('id')->all())
            ->latest('created_at')
            ->get()
            ->groupBy('unit_id');

        return $units->map(function (Unit $unit) use ($ownersByUnit, $tenantsByUnit, $documentsByUnit): array {
            $key = $this->unitKey($unit->tower, $unit->unit_no);
            $owner = $ownersByUnit->get($key);
            $tenant = $tenantsByUnit->get($key);
            $documents = ($documentsByUnit->get($unit->id) ?? collect())
                ->map(function (Document $document): array {
                    return [
                        'title' => $document->title ?: basename($document->file_path),
                        'category' => strtolower($document->category ?: 'general'),
                        'type' => strtoupper(pathinfo($document->file_path, PATHINFO_EXTENSION) ?: 'FILE'),
                        'size' => '-',
                        'uploaded' => optional($document->created_at)->format('M d, Y'),
                    ];
                })
                ->values()
                ->all();

            $derivedStatus = ($owner || $tenant) ? 'Occupied' : ($unit->status ?: 'Vacant');

            return [
                'id' => $unit->id,
                'tower' => $unit->tower,
                'unitNo' => $unit->unit_no,
                'status' => $derivedStatus,
                'owner' => $owner ? $this->fullName($owner->title, $owner->first_name, $owner->middle_name, $owner->last_name) : '-',
                'tenant' => $tenant ? $this->fullName($tenant->title, $tenant->first_name, $tenant->middle_name, $tenant->last_name) : '-',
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
