<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentDepartmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Department::create(['code' => 'it', 'name' => 'IT Department']);
        Department::create(['code' => 'hr', 'name' => 'HR Department']);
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
            'pin' => '123456',
            'file' => UploadedFile::fake()->create('doc.pdf', 100),
        ], $overrides);
    }

    public function test_non_qms_user_department_is_forced_to_their_own_regardless_of_request(): void
    {
        $user = User::factory()->create(['role' => 'Staff', 'department' => 'it', 'pin' => bcrypt('123456')]);

        $response = $this->actingAs($user)
            ->postJson('/documents/upload', $this->getUploadData(['department' => 'hr']));

        $response->assertStatus(200);

        $document = $response->json('document');
        $this->assertEquals('it', $document['department']);
    }

    public function test_qms_user_can_choose_any_department(): void
    {
        $user = User::factory()->create(['role' => 'QMS', 'department' => 'qms', 'pin' => bcrypt('123456')]);
        Department::create(['code' => 'qms', 'name' => 'QMS Department']);

        $response = $this->actingAs($user)
            ->postJson('/documents/upload', $this->getUploadData(['department' => 'hr']));

        $response->assertStatus(200);

        $document = $response->json('document');
        $this->assertEquals('hr', $document['department']);
    }

    public function test_upload_rejected_with_invalid_department_code(): void
    {
        $user = User::factory()->create(['role' => 'Staff', 'department' => 'it', 'pin' => bcrypt('123456')]);

        $response = $this->actingAs($user)
            ->postJson('/documents/upload', $this->getUploadData(['department' => 'does-not-exist']));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['department']);
        $this->assertDatabaseCount('documents', 0);
    }

    public function test_upload_rejected_when_non_qms_user_has_no_department(): void
    {
        $user = User::factory()->create(['role' => 'Staff', 'department' => null, 'pin' => bcrypt('123456')]);

        $response = $this->actingAs($user)
            ->postJson('/documents/upload', $this->getUploadData(['department' => 'it']));

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
        $this->assertDatabaseCount('documents', 0);
    }

    public function test_created_document_department_is_also_forced_for_non_qms_user(): void
    {
        $user = User::factory()->create(['role' => 'Staff', 'department' => 'it', 'pin' => bcrypt('123456')]);

        $createData = [
            'title' => 'Standard SOP Document',
            'category' => 'Manual',
            'description' => 'This SOP describes manual operation rules.',
            'document_type' => 'Internal',
            'access_setting' => 'Allow Download',
            'security_level' => 'Open',
            'template' => 'Standard Manual Template',
            'department' => 'hr',
            'pin' => '123456',
        ];

        $response = $this->actingAs($user)
            ->postJson('/documents/create', $createData);

        $response->assertStatus(200);

        $document = $response->json('document');
        $this->assertEquals('it', $document['department']);
    }
}
