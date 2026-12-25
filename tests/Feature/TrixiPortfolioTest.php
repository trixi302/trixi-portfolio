<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use App\Models\VisitorMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TrixiPortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_portfolio_renders_latest_projects(): void
    {
        Project::create([
            'title' => 'Older Activity',
            'description' => 'First item.',
            'category' => 'Class Activity',
        ]);

        $newest = Project::create([
            'title' => 'Latest Portfolio Piece',
            'description' => 'Newest item.',
            'category' => 'Web Development',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Welcome')
                ->has('projects', 2)
                ->where('projects.0.id', $newest->id)
            );
    }

    public function test_guest_visitors_are_redirected_to_login(): void
    {
        $project = Project::create([
            'title' => 'Demo Project',
            'description' => 'Protected item.',
            'category' => 'Web Development',
        ]);

        $this->get('/admin/projects')->assertRedirect('/login');
        $this->post('/admin/projects', ['title' => 'Test'])->assertRedirect('/login');
        $this->put("/admin/projects/{$project->id}", ['title' => 'Test'])->assertRedirect('/login');
        $this->delete("/admin/projects/{$project->id}")->assertRedirect('/login');
        $this->get('/admin/messages')->assertRedirect('/login');
    }

    public function test_non_owner_signed_in_user_receives_forbidden(): void
    {
        $guest = User::factory()->create(['is_owner' => false]);
        $project = Project::create([
            'title' => 'Owner Only Project',
            'description' => 'Protected.',
            'category' => 'Graphic Design',
        ]);

        $this->actingAs($guest)->get('/admin/projects')->assertForbidden();
        $this->actingAs($guest)->post('/admin/projects', [
            'title' => 'Blocked',
            'description' => 'Blocked',
            'category' => 'Web Development',
        ])->assertForbidden();
        $this->actingAs($guest)->put("/admin/projects/{$project->id}", [
            'title' => 'Blocked',
            'description' => 'Blocked',
            'category' => 'Web Development',
        ])->assertForbidden();
        $this->actingAs($guest)->delete("/admin/projects/{$project->id}")->assertForbidden();
        $this->actingAs($guest)->get('/admin/messages')->assertForbidden();
    }

    public function test_owner_can_create_update_and_delete_projects(): void
    {
        $owner = User::factory()->create(['is_owner' => true]);

        $this->actingAs($owner)
            ->post('/admin/projects', [
                'title' => 'Student Ulam Calculator',
                'description' => 'Interactive student meal budget planner built in IT 110.',
                'category' => 'Web Development',
                'tech_stack' => 'HTML, CSS, JavaScript',
                'project_url' => 'https://github.com/trixi302/ilola-project',
            ])
            ->assertRedirect('/admin/projects');

        $project = Project::where('title', 'Student Ulam Calculator')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('projects.0.title', 'Student Ulam Calculator')
            );

        $this->actingAs($owner)
            ->put("/admin/projects/{$project->id}", [
                'title' => 'Student Ulam Calculator v2',
                'description' => 'Updated interactive meal budget app.',
                'category' => 'Class Activity',
                'tech_stack' => 'HTML, CSS, jQuery',
                'project_url' => 'https://github.com/trixi302/ilola-project',
            ])
            ->assertRedirect('/admin/projects');

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('projects.0.title', 'Student Ulam Calculator v2')
            );

        $this->actingAs($owner)
            ->delete("/admin/projects/{$project->id}")
            ->assertRedirect('/admin/projects');

        $this->assertSame(0, Project::count());
    }

    public function test_missing_title_fails_validation_and_does_not_save(): void
    {
        $owner = User::factory()->create(['is_owner' => true]);

        $this->actingAs($owner)
            ->from('/admin/projects')
            ->post('/admin/projects', [
                'title' => '',
                'description' => 'Should fail without title.',
                'category' => 'Web Development',
            ])
            ->assertSessionHasErrors(['title']);

        $this->assertSame(0, Project::count());
    }

    public function test_visitor_contact_saves_and_owner_can_mark_as_read(): void
    {
        $owner = User::factory()->create(['is_owner' => true]);

        $this->post('/contact-messages', [
            'sender_name' => 'John Doe',
            'sender_email' => 'john@example.com',
            'subject' => 'Project Feedback',
            'body' => 'Great work on your portfolio!',
        ])->assertRedirect();

        $msg = VisitorMessage::firstOrFail();
        $this->assertFalse($msg->is_read);

        $this->actingAs($owner)
            ->patch("/admin/messages/{$msg->id}/toggle-read")
            ->assertRedirect('/admin/messages');

        $this->assertTrue($msg->fresh()->is_read);
    }
}
