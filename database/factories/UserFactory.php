<?php

namespace Database\Factories;

use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'handle' => fake()->unique()->regexify('[a-z]{8}[0-9]{2}'),
            'password' => 'password',
            'specialty' => 'developer',
        ];
    }

    public function in(Team $team): static
    {
        return $this->afterCreating(fn ($user) => $user->enter($team));
    }
}
