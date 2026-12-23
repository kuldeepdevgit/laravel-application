<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'sponsor_name' => fake()->name(),
            'position' => User::POSITION_LEFT,
            'user_role' => 'users',
            'user_paid' => User::UNPAID,
            'email' => fake()->unique()->safeEmail(),
            'phone_number' => fake()->numerify('98########'),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function franchise(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_franchise' => true,
        ]);
    }

    public function committee(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_committee' => true,
        ]);
    }

    /**
     * The seeded super admin: id 1, superadmin@software.com, role super_admin.
     */
    public function superAdmin(): static
    {
        return $this->state(fn (array $attributes) => [
            'id' => 1,
            'name' => 'Super Admin',
            'sponsor_name' => null,
            'user_name' => 'GSI1000001',
            'user_role' => 'super_admin',
            'email' => 'superadmin@software.com',
        ]);
    }
}
