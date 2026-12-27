<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_an_empty_portfolio(): void
    {
        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio')->has('projects', 0));
        $this->assertGuest();
    }

    public function test_guest_receives_latest_projects_first_with_id_as_tiebreaker(): void
    {
        $this->freezeTime();
        $fields = ['title' => 'Test', 'description' => 'Description', 'category' => 'Category'];
        $first = Project::create($fields);
        $second = Project::create($fields + ['project_url' => 'https://example.org']);
        $older = Project::create($fields);
        $older->created_at = now()->subDay();
        $older->save();

        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio')
            ->has('projects', 3)
            ->where('projects.0', $second->only(['id', 'title', 'description', 'category', 'project_url']))
            ->where('projects.1.id', $first->id)
            ->where('projects.1.project_url', null)
            ->where('projects.2.id', $older->id));
    }
}
