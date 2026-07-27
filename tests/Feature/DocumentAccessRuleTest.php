<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentAccessRuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Department::create(['code' => 'it', 'name' => 'IT Department']);
    }

    private function makeDocument(array $overrides = []): Document
    {
        return Document::create(array_merge([
            'document_code' => 'TEST-'.uniqid(),
            'title' => 'Test Document',
            'category' => 'Manual',
            'description' => 'Test',
            'document_type' => 'Internal',
            'access_setting' => 'View-only',
            'security_level' => 'Top Secret',
            'department' => 'it',
            'file_path' => 'documents/dummy.pdf',
            'original_filename' => 'dummy.pdf',
            'authorized_users' => [],
        ], $overrides));
    }

    public function test_creator_can_open_own_top_secret_document(): void
    {
        $creator = User::factory()->create(['department' => 'it']);
        $doc = $this->makeDocument(['created_by' => $creator->id]);

        $this->assertTrue($doc->canBeOpenedBy($creator));
    }

    public function test_authorized_user_can_open_top_secret_document(): void
    {
        $creator = User::factory()->create(['department' => 'it']);
        $authorized = User::factory()->create(['department' => 'it']);

        $doc = $this->makeDocument([
            'created_by' => $creator->id,
            'authorized_users' => [$authorized->id],
        ]);

        $this->assertTrue($doc->canBeOpenedBy($authorized));
    }

    public function test_unauthorized_user_cannot_open_top_secret_document(): void
    {
        $creator = User::factory()->create(['department' => 'it']);
        $bystander = User::factory()->create(['department' => 'it']);

        $doc = $this->makeDocument([
            'created_by' => $creator->id,
            'authorized_users' => [],
        ]);

        $this->assertFalse($doc->canBeOpenedBy($bystander));
    }

    public function test_qms_cannot_open_top_secret_document_without_authorization(): void
    {
        $creator = User::factory()->create(['department' => 'it']);
        $qms = User::factory()->create(['role' => 'QMS', 'department' => 'qms']);

        $doc = $this->makeDocument([
            'created_by' => $creator->id,
            'authorized_users' => [],
        ]);

        $this->assertFalse($doc->canBeOpenedBy($qms));

        $response = $this->actingAs($qms)->get("/documents/view-file/{$doc->id}");
        $response->assertStatus(403);
    }

    public function test_manager_cannot_open_confidential_document_of_other_department(): void
    {
        $creator = User::factory()->create(['role' => 'Staff', 'department' => 'it']);
        $manager = User::factory()->create(['role' => 'Manager', 'department' => 'hr']);

        $doc = $this->makeDocument([
            'created_by' => $creator->id,
            'security_level' => 'Confidential',
            'authorized_users' => [],
        ]);

        $this->assertFalse($doc->canBeOpenedBy($manager));

        $response = $this->actingAs($manager)->get("/documents/view-file/{$doc->id}");
        $response->assertStatus(403);
    }

    public function test_open_document_can_be_opened_by_anyone_who_sees_it(): void
    {
        $creator = User::factory()->create(['department' => 'it']);
        $bystander = User::factory()->create(['department' => 'it']);

        $doc = $this->makeDocument([
            'created_by' => $creator->id,
            'security_level' => 'Open',
        ]);

        $this->assertTrue($doc->canBeOpenedBy($bystander));
    }

    public function test_dashboard_lists_restricted_document_with_can_open_false(): void
    {
        $creator = User::factory()->create(['role' => 'PIC', 'department' => 'it']);
        $manager = User::factory()->create(['role' => 'Manager', 'department' => 'it']);
        $staff = User::factory()->create(['role' => 'Staff', 'department' => 'it']);

        $this->makeDocument([
            'created_by' => $creator->id,
            'security_level' => 'Top Secret',
            'authorized_users' => [$manager->id],
        ]);

        $response = $this->actingAs($staff)->get('/staff');
        $response->assertStatus(200);
        $response->assertSee('"can_open":false', false);
    }

    public function test_manager_can_open_document_authorized_to_them_after_pin(): void
    {
        $creator = User::factory()->create(['role' => 'PIC', 'department' => 'it']);
        $manager = User::factory()->create(['role' => 'Manager', 'department' => 'it', 'pin' => bcrypt('123456')]);

        Storage::disk('public')->put('documents/dummy.pdf', 'fake pdf content');

        $doc = $this->makeDocument([
            'created_by' => $creator->id,
            'security_level' => 'Top Secret',
            'authorized_users' => [$manager->id],
        ]);

        $this->assertTrue($doc->canBeOpenedBy($manager));

        $response = $this->actingAs($manager)->get("/documents/view-file/{$doc->id}");
        $response->assertStatus(200);

        $pinResponse = $this->actingAs($manager)
            ->postJson('/pin/verify', ['pin' => '123456']);
        $pinResponse->assertJson(['valid' => true]);
    }

    public function test_for_me_endpoint_includes_can_open_and_requires_pin_flags(): void
    {
        $creator = User::factory()->create(['role' => 'PIC', 'department' => 'it']);
        $manager = User::factory()->create(['role' => 'Manager', 'department' => 'it']);

        $this->makeDocument([
            'created_by' => $creator->id,
            'security_level' => 'Top Secret',
            'authorized_users' => [$manager->id],
        ]);

        $response = $this->actingAs($manager)->getJson('/documents/for-me');
        $response->assertStatus(200);

        $data = $response->json();
        $this->assertCount(1, $data);
        $this->assertTrue($data[0]['can_open']);
        $this->assertTrue($data[0]['requires_pin']);
    }
}
