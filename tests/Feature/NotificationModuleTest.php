<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\Lease;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class NotificationModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_contract_end_command_creates_notifications_for_qualifying_leases_without_duplicates(): void
    {
        Carbon::setTestNow('2026-04-01 10:00:00');

        try {
            $firstUser = User::factory()->create();
            $secondUser = User::factory()->create();

            $tenant = Tenant::query()->create([
                'tower' => 'Tower 1',
                'unit_label' => '101',
                'title' => 'Mr.',
                'first_name' => 'Juan',
                'last_name' => 'Dela Cruz',
            ]);

            $unit = Unit::query()->create([
                'tower' => 'Tower 1',
                'unit_no' => '101',
                'status' => 'Occupied',
            ]);

            $lease = Lease::query()->create([
                'unit_id' => $unit->id,
                'tenant_id' => $tenant->id,
                'contract_start' => '2026-03-01',
                'contract_end' => '2026-04-02',
                'is_active' => true,
                'created_by' => $firstUser->id,
                'updated_by' => $firstUser->id,
            ]);

            $eventKey = sprintf('tenant_contract_end_24h:%d:%s', $lease->id, '2026-04-02');

            $this->artisan('contracts:notify-ending')->assertExitCode(0);

            $this->assertDatabaseHas('notifications', [
                'user_id' => $firstUser->id,
                'event_key' => $eventKey,
                'type' => 'tenant_contract_end_24h',
            ]);

            $this->assertDatabaseHas('notifications', [
                'user_id' => $secondUser->id,
                'event_key' => $eventKey,
                'type' => 'tenant_contract_end_24h',
            ]);

            $this->assertSame(2, AppNotification::query()->where('event_key', $eventKey)->count());

            $this->artisan('contracts:notify-ending')->assertExitCode(0);

            $this->assertSame(2, AppNotification::query()->where('event_key', $eventKey)->count());
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_contract_end_command_ignores_non_qualifying_leases(): void
    {
        Carbon::setTestNow('2026-04-01 10:00:00');

        try {
            $user = User::factory()->create();

            $tenant = Tenant::query()->create([
                'tower' => 'Tower Z',
                'unit_label' => '999',
                'first_name' => 'Ana',
                'last_name' => 'Santos',
            ]);

            $unit = Unit::query()->create([
                'tower' => 'Tower Z',
                'unit_no' => '999',
                'status' => 'Occupied',
            ]);

            Lease::query()->create([
                'unit_id' => $unit->id,
                'tenant_id' => $tenant->id,
                'contract_start' => '2026-03-01',
                'contract_end' => '2026-04-01',
                'is_active' => true,
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            Lease::query()->create([
                'unit_id' => $unit->id,
                'tenant_id' => $tenant->id,
                'contract_start' => '2026-03-01',
                'contract_end' => '2026-04-02',
                'is_active' => false,
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            $this->artisan('contracts:notify-ending')->assertExitCode(0);

            $this->assertDatabaseCount('notifications', 0);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_notification_endpoints_list_unread_count_and_mark_as_read(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();

        $unread = AppNotification::query()->create([
            'user_id' => $user->id,
            'title' => 'Tenant Contract Ending Soon',
            'body' => 'Lease ends tomorrow.',
            'type' => 'tenant_contract_end_24h',
            'event_key' => 'tenant_contract_end_24h:1:2026-04-02',
            'is_read' => false,
            'payload' => ['lease_id' => 1],
        ]);

        AppNotification::query()->create([
            'user_id' => $user->id,
            'title' => 'Already Read',
            'body' => 'This was already read.',
            'type' => 'tenant_contract_end_24h',
            'event_key' => 'tenant_contract_end_24h:2:2026-04-02',
            'is_read' => true,
            'read_at' => now(),
            'payload' => ['lease_id' => 2],
        ]);

        $otherUserUnread = AppNotification::query()->create([
            'user_id' => $anotherUser->id,
            'title' => 'Other User Notification',
            'body' => 'Should stay unread.',
            'type' => 'tenant_contract_end_24h',
            'event_key' => 'tenant_contract_end_24h:3:2026-04-02',
            'is_read' => false,
            'payload' => ['lease_id' => 3],
        ]);

        $this->actingAs($user)
            ->getJson('/api/notifications')
            ->assertOk()
            ->assertJsonPath('unreadCount', 1)
            ->assertJsonCount(2, 'data');

        $this->actingAs($user)
            ->getJson('/api/notifications/unread-count')
            ->assertOk()
            ->assertJsonPath('unreadCount', 1);

        $this->actingAs($user)
            ->postJson('/api/notifications/read-all')
            ->assertOk()
            ->assertJsonPath('message', 'Notifications marked as read.');

        $this->assertDatabaseHas('notifications', [
            'id' => $unread->id,
            'is_read' => true,
        ]);

        $this->assertDatabaseHas('notifications', [
            'id' => $otherUserUnread->id,
            'is_read' => false,
        ]);

        $this->assertNotNull($unread->fresh()->read_at);
    }
}
