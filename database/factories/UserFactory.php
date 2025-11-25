<?php
// [file name]: database/factories/UserFactory.php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('password'),
            'role' => $this->faker->randomElement(['pembeli', 'admin_user', 'admin_produk']),
            'remember_token' => Str::random(10),
        ];
    }

    public function pembeli(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'pembeli',
        ]);
    }

    public function adminUser(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin_user',
        ]);
    }

    public function adminProduk(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin_produk',
        ]);
    }
}