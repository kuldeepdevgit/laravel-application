<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserMatchingDailyClosing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserMatchingDailyClosing>
 */
class UserMatchingDailyClosingFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'matching_date' => fake()->date(),
            'myteamleftpaidmember' => 0,
            'myteamrightpaidmember' => 0,
            'total_pair' => 0,
            'flash_out' => 0,
            'carry_fard' => 0,
            'c_type' => UserMatchingDailyClosing::CARRY_NONE,
            'total_income' => 0,
            'self_income' => 0,
            'sponsor_income' => 0,
            'grand_income' => 0,
            'upgrade_wallet' => 0,
            'recalculation_date' => null,
            'website_role' => null,
            'closing_type' => 'normal',
            'deleted_at' => 0,
        ];
    }
}
