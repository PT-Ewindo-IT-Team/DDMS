<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentLastSeenNameTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Department::create(['code' => 'it', 'name' => 'IT Department']);
    }

    /**
     * Riwayat dokumen (modal History) menampilkan "Document Viewed <user>" dari
     * last_seen_by_name. Tab "For Me" sempat tidak mengirim field ini sama sekali —
     * hanya mengirim last_seen_by mentah (ID angka) — sehingga di JS jadi "undefined".
     */
    public function test_for_me_endpoint_includes_last_seen_by_name_after_handover(): void
    {
        $creator = User::factory()->create(['role' => 'PIC', 'department' => 'it']);
        $manager = User::factory()->create(['role' => 'Manager', 'department' => 'it', 'name' => 'Manager User']);

        $doc = Document::create([
            'document_code' => 'TEST-'.uniqid(),
            'title' => 'Handover Test',
            'category' => 'Manual',
            'description' => 'Test',
            'document_type' => 'Internal',
            'access_setting' => 'View-only',
            'security_level' => 'Top Secret',
            'department' => 'it',
            'file_path' => 'documents/dummy.pdf',
            'original_filename' => 'dummy.pdf',
            'created_by' => $creator->id,
            'authorized_users' => [$manager->id],
        ]);

        $this->actingAs($manager)
            ->postJson("/documents/{$doc->id}/confirm-handover")
            ->assertStatus(200);

        $response = $this->actingAs($manager)->getJson('/documents/for-me');
        $response->assertStatus(200);

        $data = $response->json()[0];
        $this->assertSame('Manager User', $data['last_seen_by_name']);
    }

    public function test_confirm_handover_response_includes_last_seen_by_name(): void
    {
        $creator = User::factory()->create(['role' => 'PIC', 'department' => 'it']);
        $manager = User::factory()->create(['role' => 'Manager', 'department' => 'it', 'name' => 'Manager User']);

        $doc = Document::create([
            'document_code' => 'TEST-'.uniqid(),
            'title' => 'Handover Test',
            'category' => 'Manual',
            'description' => 'Test',
            'document_type' => 'Internal',
            'access_setting' => 'View-only',
            'security_level' => 'Top Secret',
            'department' => 'it',
            'file_path' => 'documents/dummy.pdf',
            'original_filename' => 'dummy.pdf',
            'created_by' => $creator->id,
            'authorized_users' => [$manager->id],
        ]);

        $response = $this->actingAs($manager)->postJson("/documents/{$doc->id}/confirm-handover");
        $response->assertStatus(200);
        $response->assertJsonPath('document.last_seen_by_name', 'Manager User');
    }
}
