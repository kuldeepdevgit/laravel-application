<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserAutoPoolMemberList;
use App\Models\UserAutoPoolTree;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserAutoPoolMemberList>
 */
class UserAutoPoolMemberListFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'left_side_member' => '1,2,3',
            'right_side_member' => '4,5,6',
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ];
    }

    public function gold(): static
    {
        return $this->state(fn (array $attributes): array => [
            'pool_type' => UserAutoPoolTree::POOL_GOLD,
        ]);
    }

    public function diamond(): static
    {
        return $this->state(fn (array $attributes): array => [
            'pool_type' => UserAutoPoolTree::POOL_DIAMOND,
        ]);
    }
}
