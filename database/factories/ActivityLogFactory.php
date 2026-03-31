<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ActivityLog>
 */
class ActivityLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'event_type' => $this->faker->randomElement(['login', 'logout', 'owner_created', 'tenant_updated']),
            'subject_type' => $this->faker->randomElement(['Owner', 'Tenant', 'Document', 'User']),
            'subject_id' => $this->faker->numberBetween(1, 999),
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->sentence(),
            'properties' => [
                'ip_address' => $this->faker->ipv4(),
            ],
        ];
    }
}
