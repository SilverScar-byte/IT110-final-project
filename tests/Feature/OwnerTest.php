<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class OwnerTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_owner_cannot_self_promote_or_access_dashboard(): void
    {
        $user = User::factory()->create()->refresh();
        $this->assertFalse($user->is_owner);
        $this->actingAs($user)->get('/dashboard')->assertForbidden();
        $this->patch('/settings/profile', [
            'name' => 'Updated',
            'email' => $user->email,
            'is_owner' => true,
        ])->assertSessionHasNoErrors();

        $this->assertSame('Updated', $user->refresh()->name);
        $this->assertFalse($user->is_owner);
        $this->assertFalse($user->isFillable('is_owner'));
        $this->get('/dashboard')->assertForbidden();
    }

    public function test_command_creates_one_owner_who_can_sign_in(): void
    {
        $password = Str::random(32);
        $this->createOwner('owner@example.com', $password, $password)->assertSuccessful();
        $owner = User::sole();
        $this->assertTrue($owner->is_owner);
        $this->assertTrue(Hash::check($password, $owner->password));
        $this->artisan('owner:create')->assertFailed();
        $this->assertDatabaseCount('users', 1);
        $this->post('/login', ['email' => $owner->email, 'password' => $password])->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk();
    }

    public function test_command_rejects_existing_accounts_and_invalid_passwords(): void
    {
        $user = User::factory()->create();
        $password = Str::random(32);
        $this->createOwner($user->email, $password, $password)->assertFailed();
        $this->createOwner('owner@example.com', 'short', 'short')->assertFailed();
        $long = Str::random(73);
        $this->createOwner('owner@example.com', $long, $long)->assertFailed();
        $this->createOwner('owner@example.com', $password, Str::random(32))->assertFailed();
        $this->assertDatabaseCount('users', 1);
        $this->assertFalse($user->refresh()->is_owner);
    }

    private function createOwner(string $email, string $password, string $confirmation)
    {
        return $this->artisan('owner:create')
            ->expectsQuestion('Name', 'Owner')
            ->expectsQuestion('Email', $email)
            ->expectsQuestion('Password', $password)
            ->expectsQuestion('Confirm password', $confirmation);
    }

    public function test_project_persists_with_optional_url(): void
    {
        $fields = ['title' => 'Example', 'description' => 'Sample', 'category' => 'Web'];
        $project = Project::create($fields)->refresh();
        $this->assertSame($fields, $project->only(array_keys($fields)));
        $this->assertNull($project->project_url);
        $this->assertNotNull($project->created_at);
        $project->update(['project_url' => 'https://example.com']);
        $this->assertSame('https://example.com', $project->refresh()->project_url);
    }
}
