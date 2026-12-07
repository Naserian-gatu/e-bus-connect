<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'FullName' => fake()->name(),
            'Email' => fake()->unique()->safeEmail(),
            'Phone' => fake()->numerify('+254 7## ### ###'),
            'PasswordHash' => static::$password ??= Hash::make('password'),
            'Role' => User::ROLE_USER,
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => ['Role' => User::ROLE_ADMIN]);
    }
}
