<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReportDocumentUploadRequest;
use App\Models\Document;
use App\Models\Owner;
use App\Models\Tenant;
use App\Models\Unit;
use App\Support\ActivityLogger;
use App\Support\GoogleDriveDocumentStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ReportDocumentController extends Controller
{
    public function __construct(private GoogleDriveDocumentStorage $googleDriveDocumentStorage) {}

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
                    $storedFile = $this->storeFile($file, [
                        'residentType' => $validated['residentType'],
                        'residentName' => $validated['residentName'],
                        'tower' => $validated['tower'],
                        'unit' => $validated['unit'],
                    ]);

                    $document = Document::create([
                        'owner_id' => $validated['residentType'] === 'Owner' ? $resident->id : null,
                        'tenant_id' => $validated['residentType'] === 'Tenant' ? $resident->id : null,
                        'unit_id' => $unitId,
                        'category' => $validated['residentType'] === 'Owner' ? 'Ownership' : 'Leases',
                        'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                        'description' => null,
                        'file_path' => $storedFile['path'],
                        'storage_disk' => $storedFile['disk'],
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

    public function destroy(Document $document): JsonResponse
    {
        if ($document->storage_disk === 'google_drive') {
            $this->googleDriveDocumentStorage->delete($document->file_path);
        } else {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return response()->json(['message' => 'Document deleted successfully.']);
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

    /**
     * @return array{disk: string, path: string}
     */
    private function storeFile(UploadedFile $file, array $context): array
    {
        if (config('services.report_documents.disk') === 'google_drive') {
            $residentFolderId = $this->googleDriveDocumentStorage->ensureResidentFolder(
                $context['tower'],
                $context['residentName'],
                $context['unit'],
                $context['residentType']
            );

            $storedFile = $this->googleDriveDocumentStorage->store(
                $file,
                $file->getClientOriginalName(),
                $residentFolderId
            );

            return [
                'disk' => 'google_drive',
                'path' => $storedFile['id'],
            ];
        }

        return [
            'disk' => 'public',
            'path' => $file->store('report-documents', 'public'),
        ];
    }

    private function transformDocument(Document $document): array
    {
        return [
            'id' => $document->id,
            'title' => $document->displayTitle(),
            'type' => $document->fileType(),
            'category' => $document->category ?: 'General',
            'uploaded' => optional($document->created_at)->format('M d, Y'),
            'description' => $document->description,
            'downloadUrl' => route('report-documents.show', ['document' => $document], false),
        ];
    }
}
