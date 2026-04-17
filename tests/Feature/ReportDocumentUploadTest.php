<?php

namespace Tests\Feature;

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
            ->assertJsonPath('documents.0.category', 'Ownership');

        $this->assertDatabaseHas('documents', [
            'owner_id' => $owner->id,
            'unit_id' => $unit->id,
            'category' => 'Ownership',
            'uploaded_by' => $user->id,
        ]);
    }
}
