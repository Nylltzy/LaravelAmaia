<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Support\GoogleDriveDocumentStorage;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportDocumentDownloadController extends Controller
{
    public function __construct(private GoogleDriveDocumentStorage $googleDriveDocumentStorage) {}

    public function __invoke(Document $document): StreamedResponse|SymfonyResponse
    {
        if ($document->storage_disk === 'google_drive') {
            return response($this->googleDriveDocumentStorage->get($document->file_path), Response::HTTP_OK, [
                'Content-Type' => $document->mime_type ?: 'application/octet-stream',
                'Content-Disposition' => 'inline; filename="'.$this->safeFilename($document->downloadFilename()).'"',
            ]);
        }

        abort_unless(Storage::disk('public')->exists($document->file_path), Response::HTTP_NOT_FOUND);

        return Storage::disk('public')->response(
            $document->file_path,
            $document->downloadFilename()
        );
    }

    private function safeFilename(string $filename): string
    {
        return str_replace(['\\', '"'], '', $filename);
    }
}
