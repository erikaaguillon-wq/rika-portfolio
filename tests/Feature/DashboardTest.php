<?php

namespace Tests\Feature;

use App\Models\Message;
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
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_visit_the_dashboard()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('dashboard'));
        $response->assertOk();
    }

    public function test_dashboard_displays_project_skill_and_message_overview_counts()
    {
        $user = User::factory()->create();
        Project::create([
            'title' => 'Portfolio',
            'description' => 'A sample project.',
            'category' => 'Web',
        ]);
        Message::create([
            'name' => 'Rika',
            'email' => 'rika@example.com',
            'subject' => 'Unread',
            'message' => 'One unread message.',
        ]);
        Message::create([
            'name' => 'Rika',
            'email' => 'rika@example.com',
            'subject' => 'Read',
            'message' => 'One read message.',
            'is_read' => true,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('projectCount', 1)
                ->has('skills', 6)
                ->where('messagesCount', 2)
                ->where('unreadMessagesCount', 1));
    }
}
