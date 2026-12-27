<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_owners_can_visit_the_dashboard()
    {
        $user = User::factory()->create(['is_owner' => true]);
        $this->actingAs($user);

        $response = $this->get('/dashboard');
        $response->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('stats', ['total' => 0, 'categories' => 0, 'linked' => 0])
            ->has('recentProjects', 0));
    }

    public function test_summary_counts_all_projects_and_limits_recent_rows_to_five(): void
    {
        $this->freezeTime();
        $this->actingAs(User::factory()->create(['is_owner' => true]));
        $ids = [];
        foreach ([null, '', '   ', 'https://example.org', null, 'https://example.net'] as $i => $url) {
            $project = Project::create([
                'title' => "Test $i",
                'description' => 'Test',
                'category' => $i % 2 ? 'A' : 'B',
                'project_url' => $url,
            ]);
            $ids[] = $project->id;
        }
        // The highest ID is older than the other five, which share a timestamp.
        $project->created_at = now()->subDay();
        $project->save();

        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page
            ->where('stats', ['total' => 6, 'categories' => 2, 'linked' => 2])
            ->where('recentProjects', fn ($rows) => $rows->pluck('id')->all() === array_reverse(array_slice($ids, 0, 5)))
            ->has('recentProjects.0.title')
            ->has('recentProjects.0.category')
            ->has('recentProjects.0.created_at'));

        $this->get('/')->assertInertia(fn (Assert $page) => $page->missing('stats')->missing('recentProjects'));
    }
}
