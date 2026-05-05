<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportDocumentDownloadController extends Controller
{
    public function __invoke(Document $document): StreamedResponse
    {
        abort_unless(Storage::disk('public')->exists($document->file_path), Response::HTTP_NOT_FOUND);

        return Storage::disk('public')->response(
            $document->file_path,
            $this->resolveDownloadFilename($document)
        );
    }

    private function resolveDownloadFilename(Document $document): string
    {
        $extension = pathinfo($document->file_path, PATHINFO_EXTENSION);
        $title = $document->title ?: pathinfo($document->file_path, PATHINFO_FILENAME);

        if ($extension === '') {
            return $title;
        }

        return $title.'.'.$extension;
    }
}
