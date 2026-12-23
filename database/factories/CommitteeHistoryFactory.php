<?php

namespace Database\Factories;

use App\Models\CommitteeHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CommitteeHistory>
 */
class CommitteeHistoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'admin_id' => User::factory(),
            'action' => CommitteeHistory::ACTION_ADDED,
        ];
    }

    public function removed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'action' => CommitteeHistory::ACTION_REMOVED,
        ]);
    }
}
