<?php

namespace App\Console\Commands;

use App\Models\AppNotification;
use App\Models\Lease;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class NotifyTenantContractEnding extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'contracts:notify-ending';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create notifications 24 hours before tenant contracts end.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $targetDate = now()->addDay()->toDateString();

        $leases = Lease::query()
            ->with(['tenant', 'unit'])
            ->where('is_active', true)
            ->whereDate('contract_end', $targetDate)
            ->get();

        if ($leases->isEmpty()) {
            $this->info('No tenant contracts ending in 24 hours.');

            return self::SUCCESS;
        }

        $users = User::query()->select('id')->get();

        if ($users->isEmpty()) {
            $this->warn('No users found to receive notifications.');

            return self::SUCCESS;
        }

        $createdCount = 0;

        foreach ($leases as $lease) {
            if (! $lease->tenant) {
                continue;
            }

            $tenantName = $this->tenantDisplayName(
                $lease->tenant->title,
                $lease->tenant->first_name,
                $lease->tenant->middle_name,
                $lease->tenant->last_name,
                (int) $lease->tenant->id
            );
            $location = $this->locationLabel(
                $lease->unit?->tower ?? $lease->tenant->tower,
                $lease->unit?->unit_no ?? $lease->tenant->unit_label
            );
            $eventKey = sprintf('tenant_contract_end_24h:%d:%s', $lease->id, $targetDate);
            $readableDate = Carbon::parse($targetDate)->format('M d, Y');

            foreach ($users as $user) {
                $notification = AppNotification::query()->firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'event_key' => $eventKey,
                    ],
                    [
                        'title' => 'Tenant Contract Ending Soon',
                        'body' => sprintf(
                            '%s%s contract ends on %s.',
                            $tenantName,
                            $location ? ' at '.$location : '',
                            $readableDate
                        ),
                        'type' => 'tenant_contract_end_24h',
                        'payload' => [
                            'lease_id' => $lease->id,
                            'tenant_id' => $lease->tenant_id,
                            'unit_id' => $lease->unit_id,
                            'contract_end' => $targetDate,
                            'tenant_name' => $tenantName,
                            'location' => $location,
                        ],
                    ]
                );

                if ($notification->wasRecentlyCreated) {
                    $createdCount++;
                }
            }
        }

        $this->info(sprintf('Created %d contract-ending notification(s).', $createdCount));

        return self::SUCCESS;
    }

    private function tenantDisplayName(
        ?string $title,
        ?string $firstName,
        ?string $middleName,
        ?string $lastName,
        int $tenantId
    ): string {
        $name = trim(implode(' ', array_filter([$title, $firstName, $middleName, $lastName])));

        return $name !== '' ? $name : 'Tenant #'.$tenantId;
    }

    private function locationLabel(?string $tower, ?string $unit): ?string
    {
        $location = trim(implode(' - ', array_filter([trim((string) $tower), trim((string) $unit)])));

        return $location !== '' ? $location : null;
    }
}
