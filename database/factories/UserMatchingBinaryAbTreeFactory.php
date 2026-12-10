<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserMatchingBinaryAbTree;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserMatchingBinaryAbTree>
 */
class UserMatchingBinaryAbTreeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'user_leftlist' => null,
            'user_onlyleft' => null,
            'user_rightlist' => null,
            'user_onlyright' => null,
        ];
    }
}
