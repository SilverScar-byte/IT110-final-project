<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    private const FIELDS = [
        'name' => 'Alex',
        'email' => 'alex@example.org',
        'message' => 'Can we discuss a project?',
    ];

    public function test_guest_can_submit_but_cannot_set_read_status(): void
    {
        $this->post('/contact', self::FIELDS + ['is_read' => true])
            ->assertRedirect('/')->assertSessionHasNoErrors();

        $message = ContactMessage::sole();
        $this->assertSame(self::FIELDS, $message->only(array_keys(self::FIELDS)));
        $this->assertFalse($message->is_read);
        $this->assertNotNull($message->created_at);
        $this->assertNotNull($message->updated_at);
        $this->assertGuest();
    }

    public function test_invalid_submissions_are_rejected(): void
    {
        foreach ([
            [],
            ['name' => ' ', 'email' => 'invalid', 'message' => []],
            ['name' => str_repeat('x', 256), 'email' => str_repeat('a', 256).'@example.org', 'message' => str_repeat('x', 5001)],
        ] as $input) {
            $this->postJson('/contact', $input)->assertUnprocessable()->assertJsonValidationErrors(array_keys(self::FIELDS));
        }

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_submission_limit_is_per_ip_and_expires(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/contact', self::FIELDS)->assertCreated();
        }

        $this->postJson('/contact', self::FIELDS)->assertTooManyRequests()->assertHeader('Retry-After');
        $this->assertDatabaseCount('contact_messages', 5);
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.1'])->postJson('/contact', self::FIELDS)->assertCreated();
        $this->travel(61)->seconds();
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])->postJson('/contact', self::FIELDS)->assertCreated();
    }

    public function test_guests_and_non_owners_cannot_view_or_change_messages(): void
    {
        $message = ContactMessage::create(self::FIELDS);
        $url = "/dashboard/inbox/{$message->id}/read";
        $this->getJson('/dashboard/inbox')->assertUnauthorized();
        $this->patchJson($url)->assertUnauthorized();

        $this->actingAs(User::factory()->create());
        $this->getJson('/dashboard/inbox')->assertForbidden();
        $this->patchJson($url)->assertForbidden();
        $this->assertFalse($message->refresh()->is_read);
    }

    public function test_only_the_owner_can_open_the_inbox_page(): void
    {
        $this->get('/dashboard/inbox')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/dashboard/inbox')->assertForbidden();
        $this->actingAs(User::factory()->create(['is_owner' => true]))
            ->get('/dashboard/inbox')->assertInertia(fn (Assert $page) => $page->component('Inbox'));
    }

    public function test_owner_inbox_is_paginated_newest_first_without_marking_messages_read(): void
    {
        $this->freezeTime();
        for ($i = 0; $i < 21; $i++) {
            $latest = ContactMessage::create(self::FIELDS);
        }

        $this->actingAs(User::factory()->create(['is_owner' => true]));
        $this->getJson('/dashboard/inbox')->assertOk()->assertJsonCount(20, 'data')
            ->assertJsonPath('data.0.id', $latest->id)
            ->assertJsonPath('data.0.is_read', false)
            ->assertJsonFragment(self::FIELDS);
        $this->getJson('/dashboard/inbox?page=2')->assertOk()->assertJsonCount(1, 'data');
        $this->assertDatabaseMissing('contact_messages', ['is_read' => true]);
    }

    public function test_owner_can_mark_only_the_selected_message_read_idempotently(): void
    {
        $message = ContactMessage::create(self::FIELDS);
        $other = ContactMessage::create(self::FIELDS);
        $this->actingAs(User::factory()->create(['is_owner' => true]));
        $url = "/dashboard/inbox/{$message->id}/read";
        $this->patchJson($url)->assertNoContent();
        $this->assertTrue($message->refresh()->is_read);
        $updated = $message->updated_at;

        $this->travel(1)->minute();
        $this->patchJson($url)->assertNoContent();
        $this->assertEquals($updated, $message->refresh()->updated_at);
        $this->assertFalse($other->refresh()->is_read);
        $this->patchJson('/dashboard/inbox/999/read')->assertNotFound();
    }
}
