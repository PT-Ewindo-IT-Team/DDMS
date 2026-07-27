<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentBusinessRulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Department::create(['code' => 'it', 'name' => 'IT Department']);
    }

    private function getUploadData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Test Document',
            'category' => 'Manual',
            'description' => 'This is a test description.',
            'document_type' => 'Internal',
            'access_setting' => 'Allow Download',
            'security_level' => 'Open',
            'department' => 'it',
            'pin' => '123456',
            'file' => UploadedFile::fake()->create('doc.pdf', 100),
        ], $overrides);
    }

    // C.1 — recordView() harus cek otorisasi dulu

    public function test_record_view_rejected_for_unauthorized_user(): void
    {
        $creator = User::factory()->create(['department' => 'it']);
        $bystander = User::factory()->create(['department' => 'it']);

        $doc = Document::create([
            'document_code' => 'TEST-'.uniqid(),
            'title' => 'Secret Doc',
            'category' => 'Manual',
            'description' => 'Test',
            'document_type' => 'Internal',
            'access_setting' => 'View-only',
            'security_level' => 'Top Secret',
            'department' => 'it',
            'file_path' => 'documents/dummy.pdf',
            'original_filename' => 'dummy.pdf',
            'created_by' => $creator->id,
            'authorized_users' => [],
        ]);

        $response = $this->actingAs($bystander)->postJson("/documents/{$doc->id}/view");
        $response->assertStatus(403);

        $doc->refresh();
        $this->assertNull($doc->last_seen_by);
    }

    public function test_record_view_allowed_for_authorized_user(): void
    {
        $creator = User::factory()->create(['department' => 'it']);
        $authorized = User::factory()->create(['department' => 'it']);

        $doc = Document::create([
            'document_code' => 'TEST-'.uniqid(),
            'title' => 'Secret Doc',
            'category' => 'Manual',
            'description' => 'Test',
            'document_type' => 'Internal',
            'access_setting' => 'View-only',
            'security_level' => 'Top Secret',
            'department' => 'it',
            'file_path' => 'documents/dummy.pdf',
            'original_filename' => 'dummy.pdf',
            'created_by' => $creator->id,
            'authorized_users' => [$authorized->id],
        ]);

        $response = $this->actingAs($authorized)->postJson("/documents/{$doc->id}/view");
        $response->assertStatus(200);

        $doc->refresh();
        $this->assertEquals($authorized->id, $doc->last_seen_by);
    }

    // C.3 — storeCreated() harus verifikasi PIN, sama seperti upload()

    public function test_create_from_template_rejected_without_pin_set(): void
    {
        $user = User::factory()->create(['department' => 'it', 'pin' => null]);

        $response = $this->actingAs($user)->postJson('/documents/create', [
            'title' => 'Doc',
            'category' => 'Manual',
            'description' => 'Test',
            'document_type' => 'Internal',
            'access_setting' => 'Allow Download',
            'security_level' => 'Open',
            'template' => 'Standard Manual Template',
            'department' => 'it',
            'pin' => '123456',
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseCount('documents', 0);
    }

    public function test_create_from_template_rejected_with_wrong_pin(): void
    {
        $user = User::factory()->create(['department' => 'it', 'pin' => bcrypt('123456')]);

        $response = $this->actingAs($user)->postJson('/documents/create', [
            'title' => 'Doc',
            'category' => 'Manual',
            'description' => 'Test',
            'document_type' => 'Internal',
            'access_setting' => 'Allow Download',
            'security_level' => 'Open',
            'template' => 'Standard Manual Template',
            'department' => 'it',
            'pin' => '000000',
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseCount('documents', 0);
    }

    // C.4 — dokumen rahasia harus punya authorized_users

    public function test_upload_top_secret_without_authorized_users_rejected(): void
    {
        $user = User::factory()->create(['department' => 'it', 'pin' => bcrypt('123456')]);

        $response = $this->actingAs($user)->postJson('/documents/upload', $this->getUploadData([
            'security_level' => 'Top Secret',
        ]));

        $response->assertStatus(422);
        $this->assertDatabaseCount('documents', 0);
    }

    public function test_upload_confidential_with_authorized_users_succeeds(): void
    {
        $user = User::factory()->create(['department' => 'it', 'pin' => bcrypt('123456')]);
        $authorized = User::factory()->create(['department' => 'it']);

        $response = $this->actingAs($user)->postJson('/documents/upload', $this->getUploadData([
            'security_level' => 'Confidential',
            'authorized_users' => json_encode([$authorized->id]),
        ]));

        $response->assertStatus(200);
        $this->assertDatabaseCount('documents', 1);
    }

    // C.5 — validasi enum & authorized_users di server

    public function test_upload_rejected_with_invalid_security_level(): void
    {
        $user = User::factory()->create(['department' => 'it', 'pin' => bcrypt('123456')]);

        $response = $this->actingAs($user)->postJson('/documents/upload', $this->getUploadData([
            'security_level' => 'Rahasia Banget',
        ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['security_level']);
    }

    public function test_upload_rejected_with_invalid_category(): void
    {
        $user = User::factory()->create(['department' => 'it', 'pin' => bcrypt('123456')]);

        $response = $this->actingAs($user)->postJson('/documents/upload', $this->getUploadData([
            'category' => 'Not A Real Category',
        ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['category']);
    }

    public function test_upload_rejected_with_nonexistent_authorized_user_id(): void
    {
        $user = User::factory()->create(['department' => 'it', 'pin' => bcrypt('123456')]);

        $response = $this->actingAs($user)->postJson('/documents/upload', $this->getUploadData([
            'security_level' => 'Confidential',
            'authorized_users' => json_encode([99999]),
        ]));

        $response->assertStatus(422);
        $this->assertDatabaseCount('documents', 0);
    }
}
