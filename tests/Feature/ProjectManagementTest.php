<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    private const INDEX = '/dashboard/projects';

    private const FIELDS = [
        'title' => 'Fixture',
        'category' => 'Test',
        'description' => 'Test description',
        'project_url' => 'https://example.org',
    ];

    public function test_all_management_routes_require_owner(): void
    {
        $project = Project::create(self::FIELDS);
        $url = self::INDEX.'/'.$project->id;
        $changes = ['title' => 'Changed'] + self::FIELDS;

        $this->get(self::INDEX)->assertRedirect('/login');
        $this->patch($url, $changes)->assertRedirect('/login');
        $this->delete($url)->assertRedirect('/login');

        $this->actingAs(User::factory()->create());
        $this->get(self::INDEX)->assertForbidden();
        $this->patch($url, $changes)->assertForbidden();
        $this->patch($url, [])->assertForbidden();
        $this->delete($url)->assertForbidden();
        $this->assertDatabaseHas('projects', self::FIELDS);
    }

    public function test_owner_can_create_a_project_visible_on_the_public_portfolio(): void
    {
        $existing = Project::create(['title' => 'Existing'] + self::FIELDS);
        $this->actingAs(User::factory()->create(['is_owner' => true]));
        $this->post(self::INDEX, self::FIELDS)->assertRedirect(self::INDEX)->assertSessionHasNoErrors();

        $this->assertDatabaseCount('projects', 2);
        $this->assertDatabaseHas('projects', self::FIELDS);
        $created = Project::where('title', self::FIELDS['title'])->sole();
        $this->get(self::INDEX)->assertInertia(fn (Assert $page) => $page
            ->where('projects.0.id', $created->id)->where('projects.1.id', $existing->id));

        auth()->logout();
        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->where('projects.0', ['id' => $created->id] + self::FIELDS)
            ->where('projects.1.id', $existing->id));
    }

    public function test_owner_can_create_a_project_without_a_url(): void
    {
        $this->actingAs(User::factory()->create(['is_owner' => true]));
        $this->post(self::INDEX, ['project_url' => ''] + self::FIELDS)
            ->assertRedirect(self::INDEX)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('projects', ['project_url' => null] + self::FIELDS);
    }

    public function test_guests_and_non_owners_cannot_create_projects(): void
    {
        $this->post(self::INDEX, self::FIELDS)->assertRedirect('/login');
        $this->actingAs(User::factory()->create());
        $this->post(self::INDEX, self::FIELDS)->assertForbidden();
        $this->post(self::INDEX, [])->assertForbidden();
        $this->assertDatabaseCount('projects', 0);
    }

    public function test_invalid_creation_does_not_save_a_project(): void
    {
        $this->actingAs(User::factory()->create(['is_owner' => true]));
        $this->from(self::INDEX)->post(self::INDEX, [])
            ->assertRedirect(self::INDEX)->assertSessionHasErrors(['title', 'category', 'description']);
        $this->post(self::INDEX, [
            'title' => str_repeat('x', 256),
            'category' => str_repeat('x', 256),
            'description' => ['invalid'],
            'project_url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors(array_keys(self::FIELDS));
        $this->post(self::INDEX, ['project_url' => 'ftp://example.org'] + self::FIELDS)
            ->assertSessionHasErrors('project_url');
        $this->assertDatabaseCount('projects', 0);
    }

    public function test_owner_can_manage_existing_projects_and_changes_reach_portfolio(): void
    {
        $this->actingAs(User::factory()->create(['is_owner' => true]));
        $this->get(self::INDEX)->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Index')->has('projects', 0));

        $project = Project::create(self::FIELDS);
        $url = self::INDEX.'/'.$project->id;
        $this->get(self::INDEX)->assertInertia(fn (Assert $page) => $page
            ->where('projects.0.id', $project->id)->has('projects.0.created_at'));

        $changes = [
            'title' => 'Updated',
            'category' => 'New category',
            'description' => 'Changed description',
            'project_url' => 'https://example.net/updated',
        ];
        $this->patch($url, $changes)->assertRedirect(self::INDEX)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('projects', $changes);
        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->where('projects.0', ['id' => $project->id] + $changes));

        $this->patch($url, ['project_url' => ''] + $changes)->assertSessionHasNoErrors();
        $this->assertNull($project->refresh()->project_url);
        $this->delete($url)->assertRedirect(self::INDEX);
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        $this->get('/')->assertInertia(fn (Assert $page) => $page->has('projects', 0));
    }

    public function test_invalid_edits_leave_database_untouched(): void
    {
        $this->actingAs(User::factory()->create(['is_owner' => true]));
        $project = Project::create(self::FIELDS);
        $url = self::INDEX.'/'.$project->id;

        $this->from(self::INDEX)->patch($url, [
            'title' => ' ',
            'category' => str_repeat('x', 256),
            'description' => [],
            'project_url' => 'javascript:alert(1)',
        ])->assertRedirect(self::INDEX)->assertSessionHasErrors(array_keys(self::FIELDS));
        $this->patch($url, ['project_url' => 'ftp://example.org'] + self::FIELDS)
            ->assertSessionHasErrors('project_url');
        $this->assertDatabaseHas('projects', self::FIELDS);
    }
}
