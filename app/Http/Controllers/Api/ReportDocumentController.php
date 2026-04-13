<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReportDocumentUploadRequest;
use App\Models\Document;
use App\Models\Owner;
use App\Models\Tenant;
use App\Models\Unit;
use App\Support\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ReportDocumentController extends Controller
{
    public function store(ReportDocumentUploadRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $resident = $this->resolveResident($validated['residentType'], $validated['residentId']);
        $this->ensureResidentNameMatches($resident, $validated['residentName']);

        $unitId = $this->resolveUnitId($validated['tower'], $validated['unit']);
        if ($unitId === null) {
            throw ValidationException::withMessages([
                'unit' => 'Unable to resolve the selected unit. Please verify the tower and unit combination.',
            ]);
        }

        $documents = DB::transaction(function () use ($request, $resident, $validated, $unitId): array {
            return collect($request->file('documents', []))
                ->map(function (UploadedFile $file) use ($request, $resident, $validated, $unitId): array {
                    $path = $file->store('report-documents', 'public');

                    $document = Document::create([
                        'owner_id' => $validated['residentType'] === 'Owner' ? $resident->id : null,
                        'tenant_id' => $validated['residentType'] === 'Tenant' ? $resident->id : null,
                        'unit_id' => $unitId,
                        'category' => $validated['residentType'] === 'Owner' ? 'Ownership' : 'Leases',
                        'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                        'description' => null,
                        'file_path' => $path,
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                        'uploaded_by' => $request->user()?->id,
                    ]);

                    return $this->transformDocument($document);
                })
                ->values()
                ->all();
        });

        ActivityLogger::log(
            'documents_uploaded',
            'Report documents uploaded',
            sprintf(
                '%d document(s) uploaded for %s.',
                count($documents),
                ActivityLogger::residentLabel(
                    $validated['tower'],
                    $validated['unit'],
                    $validated['residentName']
                )
            ),
            $request->user(),
            $resident,
            ['documents_count' => count($documents)]
        );

        return response()->json([
            'message' => 'Documents uploaded successfully.',
            'documents' => $documents,
        ], 201);
    }

    private function resolveResident(string $residentType, int $residentId): Owner|Tenant
    {
        return $residentType === 'Owner'
            ? Owner::query()->findOrFail($residentId)
            : Tenant::query()->findOrFail($residentId);
    }

    private function ensureResidentNameMatches(Owner|Tenant $resident, string $residentName): void
    {
        $expectedName = trim(implode(' ', array_filter([
            $resident->first_name,
            $resident->middle_name,
            $resident->last_name,
        ])));

        if ($this->normalizeString($expectedName) !== $this->normalizeString($residentName)) {
            throw ValidationException::withMessages([
                'residentName' => 'The selected resident does not match the provided name.',
            ]);
        }
    }

    private function normalizeString(string $value): string
    {
        return trim(mb_strtolower(preg_replace('/\s+/', ' ', $value)));
    }

    private function resolveUnitId(string $tower, string $unit): ?int
    {
        if (! Schema::hasTable('units') || ! Schema::hasColumn('units', 'tower') || ! Schema::hasColumn('units', 'unit_no')) {
            return null;
        }

        return Unit::query()
            ->where('tower', trim($tower))
            ->where('unit_no', trim($unit))
            ->value('id');
    }

    private function transformDocument(Document $document): array
    {
        /** @var \Illuminate\Contracts\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return [
            'id' => $document->id,
            'title' => $document->title ?: basename($document->file_path),
            'type' => strtoupper(pathinfo($document->file_path, PATHINFO_EXTENSION) ?: 'FILE'),
            'category' => $document->category ?: 'General',
            'uploaded' => optional($document->created_at)->format('M d, Y'),
            'description' => $document->description,
            'downloadUrl' => $disk->url($document->file_path),
        ];
    }
}
