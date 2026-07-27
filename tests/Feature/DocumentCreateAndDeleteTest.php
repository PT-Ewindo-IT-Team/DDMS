<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentCreateAndDeleteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Department::create(['code' => 'it', 'name' => 'IT Department']);
    }

    public function test_user_can_create_document_from_template(): void
    {
        $user = User::factory()->create(['department' => 'it', 'pin' => bcrypt('123456')]);
        $authorizedUser = User::factory()->create(['department' => 'it']);

        $createData = [
            'title' => 'Standard SOP Document',
            'category' => 'Manual',
            'description' => 'This SOP describes manual operation rules.',
            'document_type' => 'Internal',
            'access_setting' => 'Allow Download',
            'security_level' => 'Confidential',
            'template' => 'Standard Manual Template',
            'manual_document_number' => 'SOP-2026-001',
            'date_created' => '2026-07-09',
            'keywords' => 'SOP,manual,testing',
            'department' => 'it',
            'pin' => '123456',
            'authorized_users' => json_encode([$authorizedUser->id]),
        ];

        $response = $this->actingAs($user)
            ->postJson('/documents/create', $createData);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $document = $response->json('document');
        $this->assertEquals('Created', $document['source_type']);
        $this->assertEquals('Standard SOP Document', $document['title']);

        // Assert mock file was created in storage
        Storage::disk('public')->assertExists($document['file_path']);

        // Assert database row exists
        $this->assertDatabaseHas('documents', [
            'id' => $document['id'],
            'source_type' => 'Created',
            'title' => 'Standard SOP Document',
        ]);
    }

    public function test_user_can_delete_document(): void
    {
        $user = User::factory()->create();

        // Create a document database record
        $filePath = 'documents/created_test_sop.txt';
        Storage::disk('public')->put($filePath, 'Mock document file content');

        $document = Document::create([
            'document_code' => 'MAN-2026-0001',
            'title' => 'Test Document for Deletion',
            'category' => 'Manual',
            'description' => 'Document to be deleted.',
            'document_type' => 'Internal',
            'access_setting' => 'Allow Download',
            'security_level' => 'Open',
            'file_path' => $filePath,
            'original_filename' => 'test_sop.txt',
            'created_by' => $user->id,
            'source_type' => 'Created',
        ]);

        // Assert file exists before deletion
        Storage::disk('public')->assertExists($filePath);

        // Delete request
        $response = $this->actingAs($user)
            ->deleteJson("/documents/{$document->id}");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        // File fisik sengaja DIPERTAHANKAN sampai job purge jalan
        Storage::disk('public')->assertExists($filePath);

        // Row masih ada, tapi deleted_at-nya terisi
        $this->assertSoftDeleted('documents', [
            'id' => $document->id,
        ]);
    }

    public function test_user_cannot_delete_other_users_document(): void
    {
        $owner = User::factory()->create(['role' => 'Staff']);
        $intruder = User::factory()->create(['role' => 'Staff']);

        $document = Document::create([
            'document_code' => 'SEC-TEST-01',
            'title' => 'Dokumen Milik Orang Lain',
            'category' => 'Manual',
            'description' => 'Test',
            'document_type' => 'Internal',
            'access_setting' => 'Allow Download',
            'security_level' => 'Open',
            'file_path' => 'documents/dummy.pdf',
            'original_filename' => 'dummy.pdf',
            'created_by' => $owner->id,
        ]);

        $this->actingAs($intruder)
            ->deleteJson("/documents/{$document->id}")
            ->assertStatus(403);

        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'deleted_at' => null,
        ]);
    }

    public function test_qms_can_delete_any_document(): void
    {
        $owner = User::factory()->create(['role' => 'Staff']);
        $qms = User::factory()->create(['role' => 'QMS']);

        $document = Document::create([
            'document_code' => 'SEC-TEST-02',
            'title' => 'Dokumen Milik Staff',
            'category' => 'Manual',
            'description' => 'Test',
            'document_type' => 'Internal',
            'access_setting' => 'Allow Download',
            'security_level' => 'Open',
            'file_path' => 'documents/dummy2.pdf',
            'original_filename' => 'dummy2.pdf',
            'created_by' => $owner->id,
        ]);

        $this->actingAs($qms)
            ->deleteJson("/documents/{$document->id}")
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertSoftDeleted('documents', ['id' => $document->id]);
    }

    public function test_manager_cannot_delete_document_outside_department(): void
    {
        $owner = User::factory()->create(['role' => 'Staff', 'department' => 'hr']);
        $manager = User::factory()->create(['role' => 'Manager', 'department' => 'it']);

        $document = Document::create([
            'document_code' => 'SEC-TEST-03',
            'title' => 'Dokumen HR',
            'category' => 'Manual',
            'description' => 'Test',
            'document_type' => 'Internal',
            'access_setting' => 'Allow Download',
            'security_level' => 'Open',
            'department' => 'hr',
            'file_path' => 'documents/dummy3.pdf',
            'original_filename' => 'dummy3.pdf',
            'created_by' => $owner->id,
        ]);

        $this->actingAs($manager)
            ->deleteJson("/documents/{$document->id}")
            ->assertStatus(403);

        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'deleted_at' => null,
        ]);
    }
}
