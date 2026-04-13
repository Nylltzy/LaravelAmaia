<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SettingsPasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_password_with_correct_current_password(): void
    {
        $admin = User::factory()->create([
            'password' => 'CurrentPass123!',
        ]);

        $this->actingAs($admin)
            ->post(route('settings.password.update'), [
                'current_password' => 'CurrentPass123!',
                'password' => 'NewSecurePass456!',
                'password_confirmation' => 'NewSecurePass456!',
            ])
            ->assertRedirect(route('settings.index'))
            ->assertSessionHas('password_success', 'Admin password updated successfully.');

        $admin->refresh();

        $this->assertTrue(Hash::check('NewSecurePass456!', $admin->password));
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'event_type' => 'settings_password_updated',
            'title' => 'Admin password updated',
        ]);
    }

    public function test_admin_cannot_update_password_with_incorrect_current_password(): void
    {
        $admin = User::factory()->create([
            'password' => 'CurrentPass123!',
        ]);

        $this->actingAs($admin)
            ->from(route('settings.index'))
            ->post(route('settings.password.update'), [
                'current_password' => 'WrongCurrentPass123!',
                'password' => 'NewSecurePass456!',
                'password_confirmation' => 'NewSecurePass456!',
            ])
            ->assertRedirect(route('settings.index'))
            ->assertSessionHasErrors(['current_password']);

        $admin->refresh();

        $this->assertTrue(Hash::check('CurrentPass123!', $admin->password));
        $this->assertDatabaseMissing('activity_logs', [
            'user_id' => $admin->id,
            'event_type' => 'settings_password_updated',
        ]);
    }
}
