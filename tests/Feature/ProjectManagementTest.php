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

    public function test_guests_are_redirected_from_project_management(): void
    {
        $this->get(route('projects.index'))
            ->assertRedirect(route('login'));

        $this->post(route('projects.store'), [])
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_view_projects(): void
    {
        $user = User::factory()->create();
        Project::create([
            'title' => 'Portfolio',
            'description' => 'A sample project.',
            'category' => 'Web',
            'project_url' => 'https://example.com',
        ]);

        $this->actingAs($user)
            ->get(route('projects.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Projects')
                ->has('projects', 1)
                ->where('projects.0.title', 'Portfolio'));
    }

    public function test_public_portfolio_displays_saved_projects(): void
    {
        Project::create([
            'title' => 'Portfolio',
            'description' => 'A sample project.',
            'category' => 'Web',
            'project_url' => 'https://example.com',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Welcome')
                ->has('projects', 1)
                ->where('projects.0.title', 'Portfolio')
                ->where('projects.0.project_url', 'https://example.com'));
    }

    public function test_authenticated_users_can_create_update_and_delete_projects(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post(route('projects.store'), [
            'title' => 'Portfolio',
            'description' => 'A sample project.',
            'category' => 'Web',
            'project_url' => 'https://example.com',
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('projects.index'));

        $project = Project::query()->where('title', 'Portfolio')->firstOrFail();

        $this->put(route('projects.update', $project), [
            'title' => 'Updated portfolio',
            'description' => 'An updated project.',
            'category' => 'Applications',
            'project_url' => null,
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => 'Updated portfolio',
            'category' => 'Applications',
            'project_url' => null,
        ]);

        $this->patch(route('projects.update', $project), [
            'title' => 'Patched portfolio',
            'description' => 'A patched project.',
            'category' => 'Web',
            'project_url' => 'https://example.com/patched',
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => 'Patched portfolio',
        ]);

        $this->delete(route('projects.destroy', $project))
            ->assertRedirect(route('projects.index'));

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    public function test_project_fields_are_validated(): void
    {
        $user = User::factory()->create();
        $project = Project::create([
            'title' => 'Portfolio',
            'description' => 'A sample project.',
            'category' => 'Web',
        ]);

        $this->actingAs($user)
            ->from(route('projects.index'))
            ->post(route('projects.store'), [
                'title' => '',
                'description' => 'Description',
                'category' => 'Web',
                'project_url' => 'not-a-url',
            ])
            ->assertSessionHasErrors(['title', 'project_url'])
            ->assertRedirect(route('projects.index'));

        $this->from(route('projects.index'))
            ->patch(route('projects.update', $project), [
                'title' => '',
                'description' => '',
                'category' => '',
                'project_url' => 'not-a-url',
            ])
            ->assertSessionHasErrors(['title', 'description', 'category', 'project_url'])
            ->assertRedirect(route('projects.index'));
    }
}
