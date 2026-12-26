<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class MessageManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_can_submit_validated_contact_messages(): void
    {
        $this->from(route('home'))
            ->post(route('contact.store'), [
                'name' => 'Erika',
                'email' => 'erika@example.com',
                'subject' => 'Portfolio inquiry',
                'message' => 'I would like to know more.',
            ])
            ->assertRedirect(route('home'));

        $this->assertDatabaseHas('messages', [
            'name' => 'Erika',
            'email' => 'erika@example.com',
            'subject' => 'Portfolio inquiry',
            'message' => 'I would like to know more.',
            'is_read' => false,
        ]);
    }

    public function test_contact_message_fields_are_validated(): void
    {
        $this->from(route('home'))
            ->post(route('contact.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'subject' => '',
                'message' => '',
            ])
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message'])
            ->assertRedirect(route('home'));
    }

    public function test_guests_cannot_access_inbox_management_routes(): void
    {
        $message = $this->createMessage();

        $this->get(route('inbox'))->assertRedirect(route('login'));
        $this->patch(route('inbox.read', $message))->assertRedirect(route('login'));
        $this->delete(route('inbox.destroy', $message))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_view_mark_read_and_delete_messages(): void
    {
        $olderMessage = $this->createMessage([
            'subject' => 'Older message',
        ]);
        $olderMessage->forceFill(['created_at' => now()->subMinute()])->save();

        $newerMessage = $this->createMessage([
            'subject' => 'Newer message',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('inbox'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Inbox')
                ->has('messages', 2)
                ->where('messages.0.subject', 'Newer message')
                ->where('messages.1.subject', 'Older message'));

        $this->patch(route('inbox.read', $newerMessage))
            ->assertRedirect();

        $this->assertDatabaseHas('messages', [
            'id' => $newerMessage->id,
            'is_read' => true,
        ]);

        $this->delete(route('inbox.destroy', $newerMessage))
            ->assertRedirect();

        $this->assertDatabaseMissing('messages', ['id' => $newerMessage->id]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createMessage(array $overrides = []): Message
    {
        return Message::create(array_merge([
            'name' => 'Erika',
            'email' => 'erika@example.com',
            'subject' => 'Portfolio inquiry',
            'message' => 'A sample message.',
            'is_read' => false,
        ], $overrides));
    }
}
