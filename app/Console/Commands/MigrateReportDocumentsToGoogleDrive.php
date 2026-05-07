<?php

namespace App\Console\Commands;

use App\Models\Document;
use App\Support\GoogleDriveDocumentStorage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MigrateReportDocumentsToGoogleDrive extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-report-documents-to-google-drive
        {--limit=0 : Maximum number of records to migrate (0 = all)}
        {--dry-run : Preview the migration without updating records}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrates existing report documents from local public storage to Google Drive.';

    public function __construct(private GoogleDriveDocumentStorage $googleDriveDocumentStorage)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (config('services.report_documents.disk') !== 'google_drive') {
            $this->warn('`REPORT_DOCUMENTS_DISK` is not set to `google_drive`. Migration can still run, but uploads are currently configured for local/public disk.');
        }

        $limit = max(0, (int) $this->option('limit'));
        $dryRun = (bool) $this->option('dry-run');

        $query = Document::query()
            ->with(['owner', 'tenant', 'unit'])
            ->where('storage_disk', 'public')
            ->orderBy('id');

        if ($limit > 0) {
            $query->limit($limit);
        }

        $documents = $query->get();

        if ($documents->isEmpty()) {
            $this->info('No local/public documents found to migrate.');

            return self::SUCCESS;
        }

        $migratedCount = 0;
        $skippedCount = 0;
        $failedCount = 0;

        foreach ($documents as $document) {
            if ($document->storage_disk === 'google_drive') {
                $skippedCount++;
                $this->line(sprintf('Skipped #%d (already in google_drive).', $document->id));

                continue;
            }

            if (! Storage::disk('public')->exists($document->file_path)) {
                $skippedCount++;
                $this->warn(sprintf('Skipped #%d (missing file: %s).', $document->id, $document->file_path));

                continue;
            }

            [$tower, $residentName, $unitNumber, $residentType] = $this->resolveResidentContext($document);

            try {
                if ($dryRun) {
                    $this->line(sprintf(
                        'Dry-run #%d -> folder "%s-%s-%s-%s"',
                        $document->id,
                        $tower,
                        $residentName,
                        $unitNumber,
                        $residentType
                    ));
                    $skippedCount++;

                    continue;
                }

                $folderId = $this->googleDriveDocumentStorage->ensureResidentFolder(
                    $tower,
                    $residentName,
                    $unitNumber,
                    $residentType
                );

                $uploaded = $this->googleDriveDocumentStorage->storeFromPath(
                    Storage::disk('public')->path($document->file_path),
                    $document->downloadFilename(),
                    $document->mime_type,
                    $folderId
                );

                $document->forceFill([
                    'file_path' => $uploaded['id'],
                    'storage_disk' => 'google_drive',
                ])->save();

                $migratedCount++;
                $this->info(sprintf('Migrated #%d to Google Drive file id: %s', $document->id, $uploaded['id']));
            } catch (Throwable $exception) {
                $failedCount++;
                $this->error(sprintf('Failed #%d: %s', $document->id, $exception->getMessage()));
            }
        }

        $this->newLine();
        $this->line(sprintf('Processed: %d', $documents->count()));
        $this->line(sprintf('Migrated: %d', $migratedCount));
        $this->line(sprintf('Skipped: %d', $skippedCount));
        $this->line(sprintf('Failed: %d', $failedCount));

        return $failedCount === 0 ? self::SUCCESS : self::FAILURE;
    }

    /**
     * @return array{0: string, 1: string, 2: string, 3: string}
     */
    private function resolveResidentContext(Document $document): array
    {
        $residentType = $document->owner_id ? 'Owner' : 'Tenant';
        $resident = $document->owner_id ? $document->owner : $document->tenant;

        $residentName = trim(implode(' ', array_filter([
            $resident?->first_name,
            $resident?->middle_name,
            $resident?->last_name,
        ])));

        $tower = $document->unit?->tower ?? $resident?->tower ?? 'UnknownTower';
        $unitNumber = $document->unit?->unit_no ?? $resident?->unit_label ?? 'UnknownUnit';

        return [
            $tower,
            $residentName !== '' ? $residentName : 'UnknownResident',
            $unitNumber,
            $residentType,
        ];
    }
}
