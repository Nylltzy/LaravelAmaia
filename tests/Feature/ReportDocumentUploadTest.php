<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Owner;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportDocumentUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::forget('google_drive_document_access_token');
        config()->set('services.report_documents.disk', 'public');
        config()->set('services.google_drive.credentials_json', null);
        config()->set('services.google_drive.folder_id', null);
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

    public function test_owner_report_documents_can_be_uploaded_to_google_drive(): void
    {
        $this->fakeGoogleDriveConfig();

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'google-token'], 200),
            'https://www.googleapis.com/drive/v3/files*' => function (Request $request) {
                if ($request->method() === 'GET') {
                    return Http::response(['files' => []], 200);
                }

                return Http::response([
                    'id' => 'resident-folder-123',
                    'name' => 'Tower 1-Marco Villanueva-101-Owner',
                ], 200);
            },
            'https://www.googleapis.com/upload/drive/v3/files*' => function (Request $request) {
                $this->assertSame('POST', $request->method());
                $this->assertSame(['resident-folder-123'], $request->data()['parents'] ?? null);

                return Http::response([], 200, [
                    'Location' => 'https://www.googleapis.com/upload/session/drive-file-123',
                ]);
            },
            'https://www.googleapis.com/upload/session/drive-file-123' => Http::response([
                'id' => 'drive-file-123',
                'name' => 'deed-of-sale.pdf',
                'mimeType' => 'application/pdf',
                'size' => '122880',
            ], 200),
        ]);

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
            ->assertJsonPath('documents.0.downloadUrl', fn (string $url): bool => preg_match('#^/report-documents/\d+$#', $url) === 1);

        $this->assertDatabaseHas('documents', [
            'owner_id' => $owner->id,
            'unit_id' => $unit->id,
            'file_path' => 'drive-file-123',
            'storage_disk' => 'google_drive',
            'uploaded_by' => $user->id,
        ]);
    }

    public function test_owner_report_documents_can_be_uploaded_to_google_drive_with_user_oauth(): void
    {
        $this->fakeGoogleDriveOAuthConfig();

        Http::fake([
            'https://oauth2.googleapis.com/token' => function (Request $request) {
                $this->assertSame('refresh_token', $request->data()['grant_type'] ?? null);
                $this->assertSame('gmail-refresh-token', $request->data()['refresh_token'] ?? null);

                return Http::response(['access_token' => 'gmail-token'], 200);
            },
            'https://www.googleapis.com/drive/v3/files*' => function (Request $request) {
                if ($request->method() === 'GET') {
                    return Http::response(['files' => []], 200);
                }

                return Http::response([
                    'id' => 'resident-folder-456',
                    'name' => 'Tower 1-Marco Villanueva-101-Owner',
                ], 200);
            },
            'https://www.googleapis.com/upload/drive/v3/files*' => function (Request $request) {
                $this->assertSame('POST', $request->method());
                $this->assertSame(['resident-folder-456'], $request->data()['parents'] ?? null);

                return Http::response([], 200, [
                    'Location' => 'https://www.googleapis.com/upload/session/drive-file-456',
                ]);
            },
            'https://www.googleapis.com/upload/session/drive-file-456' => Http::response([
                'id' => 'drive-file-456',
                'name' => 'deed-of-sale.pdf',
                'mimeType' => 'application/pdf',
                'size' => '122880',
            ], 200),
        ]);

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

        $response->assertCreated();

        $this->assertDatabaseHas('documents', [
            'owner_id' => $owner->id,
            'unit_id' => $unit->id,
            'file_path' => 'drive-file-456',
            'storage_disk' => 'google_drive',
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

    public function test_google_drive_report_document_can_be_opened_through_the_application_route(): void
    {
        $this->fakeGoogleDriveConfig();

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'google-token'], 200),
            'https://www.googleapis.com/drive/v3/files/drive-file-123*' => Http::response('pdf contents', 200, [
                'Content-Type' => 'application/pdf',
            ]),
        ]);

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

        $document = Document::query()->create([
            'owner_id' => $owner->id,
            'unit_id' => $unit->id,
            'category' => 'Ownership',
            'title' => 'deed-of-sale',
            'file_path' => 'drive-file-123',
            'storage_disk' => 'google_drive',
            'mime_type' => 'application/pdf',
            'file_size' => 120,
            'uploaded_by' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('report-documents.show', ['document' => $document], false))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertContent('pdf contents');
    }

    public function test_google_drive_report_document_can_be_deleted_and_removed_from_google_drive(): void
    {
        $this->fakeGoogleDriveOAuthConfig();

        Http::fake([
            'https://oauth2.googleapis.com/token' => function (Request $request) {
                $this->assertSame('refresh_token', $request->data()['grant_type'] ?? null);
                $this->assertSame('gmail-refresh-token', $request->data()['refresh_token'] ?? null);

                return Http::response(['access_token' => 'gmail-token'], 200);
            },
            'https://www.googleapis.com/drive/v3/files/drive-file-123?supportsAllDrives=true' => Http::response('', 204),
        ]);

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

        $document = Document::query()->create([
            'owner_id' => $owner->id,
            'unit_id' => $unit->id,
            'category' => 'Ownership',
            'title' => 'deed-of-sale',
            'file_path' => 'drive-file-123',
            'storage_disk' => 'google_drive',
            'mime_type' => 'application/pdf',
            'file_size' => 120,
            'uploaded_by' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->delete('/api/report-documents/'.$document->id);

        $response->assertOk()
            ->assertJson(['message' => 'Document deleted successfully.']);

        $this->assertDatabaseMissing('documents', [
            'id' => $document->id,
        ]);
    }

    private function fakeGoogleDriveConfig(): void
    {
        Cache::forget('google_drive_document_access_token');

        config()->set('services.report_documents.disk', 'google_drive');
        config()->set('services.google_drive.folder_id', 'folder-123');
        config()->set('services.google_drive.credentials_json', json_encode([
            'client_email' => 'amaia-documents@example.iam.gserviceaccount.com',
            'private_key' => <<<'PEM'
-----BEGIN PRIVATE KEY-----
MIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQDCCpX5+g4ck8LX
KNNrA31kjTt5lilpsLp8QW//f5HEFIV3uYF9WjIqtpgWmNqO9Gmqp0LkVrIyuy5R
xGvr2N0Qq5Nsc1WunWigSwv7HF8NOZ4DHFDeUdDK47YmlzYV3YqesS+fDYHRGPxf
ybiHqHzllxsE9cD4tdqiyAwGUd4n9o5nnhO8mXVfmI5SEY5WwgtGe+R2g/o5yOf+
Ev8/ZGtLNwev+omwYBM3M2kbcl8HaRcmTlEKEw1u4j/WLoZNDZRM5M4pPx6JDkEG
ICdlo7j1FVY8Fy1hgG4+SNxeWI0vxZBp3FfevYU7J5UtdYmMcTRhWa0IoTwKvf6r
V8+XG1ZxAgMBAAECggEAfGEcDFhrKxExkSvo4p3WBTgNtHN0BOg7az7oXk8m62NK
fz+RpZ14rGVaTvr+pQdzt5v6ci7hlS8pX1bKbQlEH/Z1hz4Z/tZz+OxaJ5EmvB6J
7xyy7ZSEtzRyQmVe3H33gFGI9WKiS7+YmAFvkr6D2LQSZDwky5AvcH1DLfzVlNkD
iYwggrLUUBaKR5M/+4AuoG3W3bT66IYbl33+fd5PuLLn2jlfOJzGpKpr6pFqmyBD
M82LMRXvq2XXlNi+qHT4vQaUjgOKb89khQcN0ccBJYSj3OhZTPtFyUnvYKcuf1SU
w9KjFcjIiU+uE0axCKrx9exyB9cXywZUQtUb0+QjgQKBgQD+vu/FH5Z+zpTupU3M
zqEzM3xF3FUBjxQIzSEvN77KwJcE4vweplZ7ECjJy1rFehR+W0QgwFtPLBz4nET2
PcPPs64hWSEZZDuZF8vUVX9sjdVesVwBn0K+EY+EXQ3iKYNsnSCGcawrdDPFcvhI
4z/Cp/wqUf8cbpWpIiW3i6GMCQKBgQDCxpwCbjvWJUUCGyvxR5MWWO9nJ9di5mzz
YH6O5kQDAneSwtCWAc4n+CEWkcv9qZhV50bb0fY6l45yp50u/8FQAfBvTMN3Z1H1
CR3FLXD+aL9l3Z5gof7Ut6G1qJjz+rJXPXsMHEgAsJW2duOK8eq4VG+tMdHB9p+4
ZDMqNDAX2QKBgFlPTkJ5OLPq45KtkFst4Z3hXdfFSax31kK4MLIN8s9duffmmwIO
YWkIxrYcg9lJ1W7w3Rq+pJFxajl2FLssCr2A85pWggZjAT+q6XRxDfiISAtMEUdu
n2tKv7Yz1GjyRnwXxl5JuXuPvrSKi+qpWYHWUdn97AnDpa3QPgdm1FlhAoGAQ+o7
18PgsDuQPiIV+RDbJDCcZh2dPCP12Fh//8GiN5+vk3l8ZwJ+LM7yj+dnzZHy09bI
xrRck68DjT/uTDSFHILGyXg2Ojf9l7E9vFQZqRCLcjZQaaAZzt2mGcd2dRw4AGXk
JaS03AU69Q9U5PRVDZK2qvR4aTYyd5oQeLlODeECgYEA3jPmX4fk+yIUUnuBEGEz
yEEBg5X3VZG82zY/1kIPK2gD0BupKcFlHC/ajBljBhzDLtJ2OEXg/eNyeAjl8vYE
IrWXM7GxC/KKQ35nuYuGvK4wIdrd3sucGt7pJezzPqilbjREnGxqTDDO5feVlh6G
+4DJNm6m4XV4h9BQsXDKHyw=
-----END PRIVATE KEY-----
PEM,
            'token_uri' => 'https://oauth2.googleapis.com/token',
        ], JSON_THROW_ON_ERROR));
    }

    private function fakeGoogleDriveOAuthConfig(): void
    {
        Cache::forget('google_drive_document_access_token');

        config()->set('services.report_documents.disk', 'google_drive');
        config()->set('services.google_drive.folder_id', 'folder-123');
        config()->set('services.google_drive.credentials_json', null);
        config()->set('services.google_drive.client_id', 'gmail-client-id');
        config()->set('services.google_drive.client_secret', 'gmail-client-secret');
        config()->set('services.google_drive.refresh_token', 'gmail-refresh-token');
    }
}
