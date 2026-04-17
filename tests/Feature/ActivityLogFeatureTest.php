<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLogFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_creates_activity_log_entry(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'event_type' => 'login',
            'title' => 'User logged in',
        ]);
    }

    public function test_dashboard_displays_recent_activity_entries(): void
    {
        $user = User::factory()->create(['name' => 'Amaia Admin']);

        ActivityLog::factory()->count(8)->create([
            'user_id' => $user->id,
            'event_type' => 'documents_uploaded',
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Recent Activity')
            ->assertSee('Showing 3 visible &middot; 8 total events', false)
            ->assertSee('View more');
    }

    public function test_owner_creation_writes_activity_log(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/api/owners', [
            'tower' => 'Tower 1',
            'unit' => '101',
            'title' => 'Mr.',
            'first' => 'Marco',
            'last' => 'Villanueva',
        ])->assertCreated();

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'event_type' => 'owner_created',
            'title' => 'Owner record added',
        ]);
    }

    public function test_activity_logs_page_displays_full_history(): void
    {
        $user = User::factory()->create(['name' => 'Amaia Admin']);

        ActivityLog::factory()->create([
            'user_id' => $user->id,
            'event_type' => 'login',
            'title' => 'User logged in',
            'description' => 'Amaia Admin signed in.',
        ]);

        $this->actingAs($user)
            ->get('/activity-logs')
            ->assertOk()
            ->assertSee('Activity Logs')
            ->assertSee('User logged in')
            ->assertSee('Amaia Admin');
    }
}
