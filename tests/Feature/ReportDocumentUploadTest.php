<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Owner;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportDocumentUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.report_documents.disk', 'public');
    }

    public function test_owner_report_documents_are_uploaded_and_saved(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'role' => 'admin',
        ]);
        $owner = Owner::query()->create([
            'tower' => 'Tower 1',
            'unit_label' => '101',
            'first_name' => 'Marco',
            'last_name' => 'Villanueva',
        ]);
        $unit = Unit::query()->create([
            'tower' => 'Tower 1',
            'unit_no' => '101',
            'status' => 'Occupied',
        ]);

        $response = $this->actingAs($user)->post('/api/report-documents', [
            'residentId' => $owner->id,
            'residentType' => 'Owner',
            'tower' => 'Tower 1',
            'unit' => '101',
            'residentName' => 'Marco Villanueva',
            'documents' => [
                UploadedFile::fake()->create('deed-of-sale.pdf', 120, 'application/pdf'),
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('documents.0.category', 'Ownership')
            ->assertJsonPath('documents.0.downloadUrl', fn (string $url): bool => preg_match('#^/report-documents/\d+$#', $url) === 1);

        $this->assertDatabaseHas('documents', [
            'owner_id' => $owner->id,
            'unit_id' => $unit->id,
            'category' => 'Ownership',
            'storage_disk' => 'public',
            'uploaded_by' => $user->id,
        ]);
    }

    public function test_uploaded_report_document_can_be_opened_through_the_application_route(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $owner = Owner::query()->create([
            'tower' => 'Tower 1',
            'unit_label' => '101',
            'first_name' => 'Marco',
            'last_name' => 'Villanueva',
        ]);

        $unit = Unit::query()->create([
            'tower' => 'Tower 1',
            'unit_no' => '101',
            'status' => 'Occupied',
        ]);

        $filePath = UploadedFile::fake()
            ->create('deed-of-sale.pdf', 120, 'application/pdf')
            ->store('report-documents', 'public');

        $document = Document::query()->create([
            'owner_id' => $owner->id,
            'unit_id' => $unit->id,
            'category' => 'Ownership',
            'title' => 'deed-of-sale',
            'file_path' => $filePath,
            'mime_type' => 'application/pdf',
            'file_size' => Storage::disk('public')->size($filePath),
            'uploaded_by' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('report-documents.show', ['document' => $document], false))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

}
