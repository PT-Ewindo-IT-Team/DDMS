<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Document;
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
    }

    public function test_user_can_create_document_from_template(): void
    {
        $user = User::factory()->create();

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

        // Assert file is deleted from storage
        Storage::disk('public')->assertMissing($filePath);

        // Assert database record is deleted
        $this->assertDatabaseMissing('documents', [
            'id' => $document->id,
        ]);
    }
}
