<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Withdrawal>
 */
class WithdrawalFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quote = Withdrawal::quote(fake()->randomFloat(2, 100, 5000));

        return [
            'user_id' => User::factory(),
            'amount' => $quote['amount'],
            'admin_charge' => $quote['admin_charge'],
            'tds' => $quote['tds'],
            'grand_amount' => $quote['grand_amount'],
            'status' => Withdrawal::STATUS_PENDING,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Withdrawal::STATUS_APPROVED,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Withdrawal::STATUS_REJECTED,
        ]);
    }
}
