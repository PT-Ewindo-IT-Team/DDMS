<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Department::create(['code' => 'it', 'name' => 'IT Department']);
    }

    private function getUploadData($file)
    {
        return [
            'title' => 'Test Document',
            'category' => 'Manual',
            'description' => 'This is a test description.',
            'document_type' => 'Internal',
            'access_setting' => 'Allow Download',
            'security_level' => 'Open',
            'department' => 'it',
            'pin' => '123456',
            'file' => $file,
        ];
    }

    public function test_user_can_upload_allowed_file_types(): void
    {
        $user = User::factory()->create(['pin' => bcrypt('123456'), 'department' => 'it']);

        $allowedExtensions = ['pdf'];

        foreach ($allowedExtensions as $extension) {
            $file = UploadedFile::fake()->create("test_doc.{$extension}", 100);

            $response = $this->actingAs($user)
                ->postJson('/documents/upload', $this->getUploadData($file));

            $response->assertStatus(200);
            $response->assertJson([
                'success' => true,
            ]);

            $document = $response->json('document');
            Storage::disk('public')->assertExists($document['file_path']);
        }
    }

    public function test_user_cannot_upload_disallowed_file_types(): void
    {
        $user = User::factory()->create(['pin' => bcrypt('123456'), 'department' => 'it']);

        $disallowedExtensions = ['png', 'jpg', 'docx', 'txt', 'xls', 'xlsx', 'xlss', 'csv'];

        foreach ($disallowedExtensions as $extension) {
            $file = UploadedFile::fake()->create("test_doc.{$extension}", 100);

            $response = $this->actingAs($user)
                ->postJson('/documents/upload', $this->getUploadData($file));

            $response->assertStatus(422);
            $response->assertJsonValidationErrors(['file']);
        }
    }

    public function test_upload_rejected_with_wrong_pin(): void
    {
        $user = User::factory()->create(['pin' => bcrypt('123456')]);
        $file = UploadedFile::fake()->create('doc.pdf', 100);

        $data = $this->getUploadData($file);
        $data['pin'] = '999999';

        $this->actingAs($user)
            ->postJson('/documents/upload', $data)
            ->assertStatus(422);

        $this->assertDatabaseCount('documents', 0);
    }

    public function test_upload_rejected_when_user_has_no_pin(): void
    {
        $user = User::factory()->create(['pin' => null]);
        $file = UploadedFile::fake()->create('doc.pdf', 100);

        $this->actingAs($user)
            ->postJson('/documents/upload', $this->getUploadData($file))
            ->assertStatus(422);

        $this->assertDatabaseCount('documents', 0);
    }

    public function test_authorized_user_can_view_document_file(): void
    {
        $user = User::factory()->create();
        $file = UploadedFile::fake()->create('doc.pdf', 100);

        $doc = Document::create([
            'document_code' => 'TEST-01',
            'title' => 'Test PDF',
            'category' => 'Manual',
            'description' => 'Test',
            'document_type' => 'Internal',
            'access_setting' => 'View-only',
            'security_level' => 'Open',
            'file_path' => $file->store('documents', 'public'),
            'original_filename' => 'doc.pdf',
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->get("/documents/view-file/{$doc->id}");

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_unauthorized_user_cannot_view_confidential_document_file(): void
    {
        $creator = User::factory()->create();
        $otherUser = User::factory()->create();
        $file = UploadedFile::fake()->create('doc.pdf', 100);

        $doc = Document::create([
            'document_code' => 'TEST-02',
            'title' => 'Test PDF',
            'category' => 'Manual',
            'description' => 'Test',
            'document_type' => 'Internal',
            'access_setting' => 'View-only',
            'security_level' => 'Confidential',
            'file_path' => $file->store('documents', 'public'),
            'original_filename' => 'doc.pdf',
            'created_by' => $creator->id,
            'authorized_users' => [],
        ]);

        $response = $this->actingAs($otherUser)
            ->get("/documents/view-file/{$doc->id}");

        $response->assertStatus(403);
    }
}
