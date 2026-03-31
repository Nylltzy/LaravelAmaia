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
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ReportDocumentController extends Controller
{
    public function store(ReportDocumentUploadRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $residentType = $validated['residentType'];
        $resident = $residentType === 'Owner'
            ? Owner::query()->findOrFail($validated['residentId'])
            : Tenant::query()->findOrFail($validated['residentId']);

        $unitId = $this->resolveUnitId($validated['tower'], $validated['unit']);

        $documents = DB::transaction(function () use ($request, $resident, $residentType, $unitId): array {
            return collect($request->file('documents', []))
                ->map(function (UploadedFile $file) use ($request, $resident, $residentType, $unitId): array {
                    $path = $file->store('report-documents', 'public');

                    $document = new Document([
                        'unit_id' => $unitId,
                        'category' => $residentType === 'Owner' ? 'Ownership' : 'Leases',
                        'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                        'description' => null,
                        'file_path' => $path,
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                        'uploaded_by' => $request->user()?->id,
                    ]);

                    if ($residentType === 'Owner') {
                        $document->owner_id = $resident->id;
                    } else {
                        $document->tenant_id = $resident->id;
                    }

                    $document->save();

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
        return [
            'id' => $document->id,
            'title' => $document->title ?: basename($document->file_path),
            'type' => strtoupper(pathinfo($document->file_path, PATHINFO_EXTENSION) ?: 'FILE'),
            'category' => $document->category ?: 'General',
            'uploaded' => optional($document->created_at)->format('M d, Y'),
            'description' => $document->description,
            'downloadUrl' => Storage::disk('public')->url($document->file_path),
        ];
    }
}
