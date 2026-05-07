<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Owner;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResidentRecordApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_records_are_saved_listed_updated_and_deleted(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $createResponse = $this->actingAs($user)->postJson('/api/owners', [
            'tower' => 'A',
            'unit' => '101',
            'parking' => 'P-01',
            'contractStart' => '2026-03-01',
            'contractEnd' => '2027-03-01',
            'title' => 'Mr.',
            'first' => 'Juan',
            'middle' => 'Dela',
            'last' => 'Cruz',
            'tin' => '123-456-789-000',
            'kids' => 'Kid One|F|9|2017-01-01|Grade 4',
            'emergencyName' => 'Maria Cruz',
            'emergencyRelation' => 'Sister',
            'emergencyContact' => '09123456789',
        ]);

        $createResponse->assertCreated()->assertJsonPath('first', 'Juan');
        $ownerId = $createResponse->json('id');

        $this->assertDatabaseHas('owners', [
            'id' => $ownerId,
            'first_name' => 'Juan',
            'last_name' => 'Cruz',
            'unit_label' => '101',
        ]);

        $this->assertDatabaseHas('unit_owner_assignments', [
            'owner_id' => $ownerId,
            'assigned_start' => '2026-03-01 00:00:00',
            'assigned_end' => '2027-03-01 00:00:00',
            'is_active' => true,
        ]);

        $this->actingAs($user)->getJson('/api/owners')
            ->assertOk()
            ->assertJsonFragment([
                'id' => $ownerId,
                'first' => 'Juan',
                'last' => 'Cruz',
            ]);

        $this->actingAs($user)->putJson('/api/owners/'.$ownerId, [
            'tower' => 'A',
            'unit' => '101',
            'parking' => 'P-02',
            'contractStart' => '2026-04-01',
            'contractEnd' => '2027-04-01',
            'title' => 'Mr.',
            'first' => 'Juan',
            'middle' => 'Dela',
            'last' => 'Santos',
            'tin' => '123-456-789-000',
        ])->assertOk()->assertJsonPath('last', 'Santos');

        $this->assertDatabaseHas('owners', [
            'id' => $ownerId,
            'last_name' => 'Santos',
            'parking' => 'P-02',
        ]);

        $this->actingAs($user)->deleteJson('/api/owners/'.$ownerId)->assertOk();
        $this->assertSoftDeleted('owners', ['id' => $ownerId]);
        $this->assertNull(Owner::query()->find($ownerId));
        $this->assertNotNull(Owner::withTrashed()->find($ownerId));
    }

    public function test_tenant_records_are_saved_listed_updated_and_deleted(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $createResponse = $this->actingAs($user)->postJson('/api/tenants', [
            'tower' => 'B',
            'unit' => '202',
            'parking' => 'P-11',
            'contractStart' => '2026-05-01',
            'contractEnd' => '2027-05-01',
            'title' => 'Ms.',
            'first' => 'Ana',
            'last' => 'Reyes',
            'tin' => '321-654-987-000',
            'vehicles' => 'Car|Toyota|Vios|White|ABC1234',
            'emergencyName' => 'Leo Reyes',
            'emergencyRelation' => 'Brother',
            'emergencyContact' => '09987654321',
        ]);

        $createResponse->assertCreated()->assertJsonPath('first', 'Ana');
        $tenantId = $createResponse->json('id');

        $this->assertDatabaseHas('tenants', [
            'id' => $tenantId,
            'first_name' => 'Ana',
            'last_name' => 'Reyes',
            'unit_label' => '202',
        ]);

        $this->assertDatabaseHas('leases', [
            'tenant_id' => $tenantId,
            'contract_start' => '2026-05-01 00:00:00',
            'contract_end' => '2027-05-01 00:00:00',
            'is_active' => true,
        ]);

        $this->actingAs($user)->getJson('/api/tenants')
            ->assertOk()
            ->assertJsonFragment([
                'id' => $tenantId,
                'first' => 'Ana',
                'last' => 'Reyes',
            ]);

        $this->actingAs($user)->putJson('/api/tenants/'.$tenantId, [
            'tower' => 'B',
            'unit' => '202',
            'parking' => 'P-12',
            'contractStart' => '2026-06-01',
            'contractEnd' => '2027-06-01',
            'title' => 'Ms.',
            'first' => 'Ana',
            'last' => 'Lopez',
            'tin' => '321-654-987-000',
        ])->assertOk()->assertJsonPath('last', 'Lopez');

        $this->assertDatabaseHas('tenants', [
            'id' => $tenantId,
            'last_name' => 'Lopez',
            'parking' => 'P-12',
        ]);

        $this->actingAs($user)->deleteJson('/api/tenants/'.$tenantId)->assertOk();
        $this->assertSoftDeleted('tenants', ['id' => $tenantId]);
        $this->assertNull(Tenant::query()->find($tenantId));
        $this->assertNotNull(Tenant::withTrashed()->find($tenantId));
    }

    public function test_tenant_records_include_the_owner_of_the_selected_unit(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/api/owners', [
            'tower' => 'A',
            'unit' => '303',
            'parking' => 'P-21',
            'contractStart' => '2026-01-01',
            'contractEnd' => '2027-01-01',
            'title' => 'Mr.',
            'first' => 'Carlos',
            'middle' => 'Dela',
            'last' => 'Rosa',
            'tin' => '123-456-789-000',
        ])->assertCreated();

        $tenantResponse = $this->actingAs($user)->postJson('/api/tenants', [
            'tower' => 'A',
            'unit' => '303',
            'parking' => 'P-22',
            'contractStart' => '2026-06-01',
            'contractEnd' => '2027-06-01',
            'title' => 'Ms.',
            'first' => 'Andrea',
            'last' => 'Lopez',
            'tin' => '321-654-987-000',
        ]);

        $tenantResponse
            ->assertCreated()
            ->assertJsonPath('ownerName', 'Mr. Carlos Dela Rosa');

        $this->actingAs($user)->getJson('/api/tenants')
            ->assertOk()
            ->assertJsonFragment([
                'unit' => '303',
                'ownerName' => 'Mr. Carlos Dela Rosa',
            ]);

        $this->actingAs($user)->getJson('/api/owners')
            ->assertOk()
            ->assertJsonFragment([
                'unit' => '303',
                'currentTenantName' => 'Ms. Andrea Lopez',
            ]);

        $this->actingAs($user)->getJson('/api/units')
            ->assertOk()
            ->assertJsonFragment([
                'tower' => 'Tower 1',
                'unitNo' => '303',
                'status' => 'Occupied',
                'owner' => 'Mr. Carlos Dela Rosa',
                'tenant' => 'Ms. Andrea Lopez',
                'tenantLeaseType' => 'Long Term',
                'tenantContractEnd' => '2027-06-01',
            ]);
    }

    public function test_historical_owner_does_not_mark_the_unit_as_occupied(): void
    {
        $user = User::factory()->create();

        Unit::query()->create([
            'tower' => 'Tower 1',
            'unit_no' => '404',
            'status' => 'Vacant',
        ]);

        $this->actingAs($user)->postJson('/api/owners', [
            'tower' => 'A',
            'unit' => '404',
            'parking' => 'P-31',
            'contractStart' => '2024-01-01',
            'contractEnd' => '2024-12-31',
            'isHistoricalOwner' => true,
            'title' => 'Ms.',
            'first' => 'Lara',
            'last' => 'Diaz',
            'tin' => '555-666-777-888',
        ])->assertCreated();

        $this->assertDatabaseHas('unit_owner_assignments', [
            'owner_id' => Owner::query()->where('first_name', 'Lara')->value('id'),
            'is_active' => false,
        ]);

        $this->assertDatabaseHas('units', [
            'tower' => 'Tower 1',
            'unit_no' => '404',
            'status' => 'Vacant',
        ]);

        $this->actingAs($user)->getJson('/api/units')
            ->assertOk()
            ->assertJsonFragment([
                'tower' => 'Tower 1',
                'unitNo' => '404',
                'status' => 'Vacant',
                'owner' => '-',
                'tenant' => '-',
            ]);
    }

    public function test_owner_can_be_assigned_to_a_unit_for_rent_while_the_unit_stays_vacant(): void
    {
        $user = User::factory()->create();

        $ownerResponse = $this->actingAs($user)->postJson('/api/owners', [
            'tower' => 'A',
            'unit' => '405',
            'parking' => 'P-32',
            'contractStart' => '2026-02-01',
            'contractEnd' => '2027-02-01',
            'unitUse' => 'for_rent',
            'title' => 'Mr.',
            'first' => 'Noel',
            'last' => 'Garcia',
            'tin' => '444-555-666-777',
        ])->assertCreated();

        $ownerId = $ownerResponse->json('id');

        $this->assertDatabaseHas('unit_owner_assignments', [
            'owner_id' => $ownerId,
            'unit_use' => 'for_rent',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('units', [
            'tower' => 'Tower 1',
            'unit_no' => '405',
            'status' => 'Vacant',
        ]);

        $this->actingAs($user)->getJson('/api/units')
            ->assertOk()
            ->assertJsonFragment([
                'tower' => 'Tower 1',
                'unitNo' => '405',
                'status' => 'Vacant',
                'owner' => 'Mr. Noel Garcia',
                'tenant' => '-',
            ]);
    }

    public function test_owner_occupied_unit_becomes_vacant_when_owner_is_updated_to_for_rent(): void
    {
        $user = User::factory()->create();

        $ownerResponse = $this->actingAs($user)->postJson('/api/owners', [
            'tower' => 'A',
            'unit' => '406',
            'parking' => 'P-33',
            'contractStart' => '2026-02-01',
            'contractEnd' => '2027-02-01',
            'unitUse' => 'owner_occupied',
            'title' => 'Ms.',
            'first' => 'Maya',
            'last' => 'Flores',
            'tin' => '444-555-666-777',
        ])->assertCreated();

        $ownerId = $ownerResponse->json('id');

        $this->actingAs($user)->getJson('/api/units')
            ->assertOk()
            ->assertJsonFragment([
                'tower' => 'Tower 1',
                'unitNo' => '406',
                'status' => 'Occupied',
                'owner' => 'Ms. Maya Flores',
                'tenant' => '-',
            ]);

        $this->actingAs($user)->putJson('/api/owners/'.$ownerId, [
            'tower' => 'A',
            'unit' => '406',
            'parking' => 'P-33',
            'contractStart' => '2026-02-01',
            'contractEnd' => '2027-02-01',
            'unitUse' => 'for_rent',
            'title' => 'Ms.',
            'first' => 'Maya',
            'last' => 'Flores',
            'tin' => '444-555-666-777',
        ])->assertOk()->assertJsonPath('unitUse', 'for_rent');

        $this->assertDatabaseHas('unit_owner_assignments', [
            'owner_id' => $ownerId,
            'unit_use' => 'for_rent',
            'is_active' => true,
        ]);

        $this->actingAs($user)->getJson('/api/units')
            ->assertOk()
            ->assertJsonFragment([
                'tower' => 'Tower 1',
                'unitNo' => '406',
                'status' => 'Vacant',
                'owner' => 'Ms. Maya Flores',
                'tenant' => '-',
            ]);
    }

    public function test_owner_records_include_current_tenant_even_when_the_tenant_has_no_lease_record(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/api/owners', [
            'tower' => 'A',
            'unit' => '410',
            'parking' => 'P-33',
            'contractStart' => '2026-02-01',
            'contractEnd' => '2027-02-01',
            'title' => 'Mr.',
            'first' => 'Paolo',
            'last' => 'Mendoza',
            'tin' => '222-333-444-555',
        ])->assertCreated();

        $this->actingAs($user)->postJson('/api/tenants', [
            'tower' => 'A',
            'unit' => '410',
            'parking' => 'P-34',
            'title' => 'Ms.',
            'first' => 'Rina',
            'last' => 'Santos',
            'tin' => '111-222-333-444',
        ])->assertCreated();

        $this->actingAs($user)->getJson('/api/owners')
            ->assertOk()
            ->assertJsonFragment([
                'unit' => '410',
                'currentTenantName' => 'Ms. Rina Santos',
            ]);
    }

    public function test_uploaded_report_documents_return_application_download_urls(): void
    {
        Storage::fake('public');
        config()->set('services.report_documents.disk', 'public');

        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $unit = Unit::query()->create([
            'tower' => 'Tower 1',
            'unit_no' => '101',
            'status' => 'Occupied',
        ]);

        $owner = Owner::query()->create([
            'tower' => 'Tower 1',
            'unit_label' => '101',
            'first_name' => 'Marco',
            'middle_name' => 'Santos',
            'last_name' => 'Villanueva',
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->post('/api/report-documents', [
            'residentId' => $owner->id,
            'residentType' => 'Owner',
            'tower' => 'Tower 1',
            'unit' => '101',
            'residentName' => 'Marco Santos Villanueva',
            'documents' => [
                UploadedFile::fake()->create('proof.pdf', 120, 'application/pdf'),
            ],
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('documents.0.downloadUrl', fn (string $url): bool => preg_match('#^/report-documents/\d+$#', $url) === 1);

        $document = Document::query()->firstOrFail();

        $this->assertSame($owner->id, $document->owner_id);
        $this->assertSame($unit->id, $document->unit_id);
        Storage::disk('public')->assertExists($document->file_path);
    }
}
