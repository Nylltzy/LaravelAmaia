<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportDocumentDownloadController extends Controller
{
    public function __invoke(Document $document): StreamedResponse|SymfonyResponse
    {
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
