<?php

namespace Database\Factories;

use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

class MissionFactory extends Factory
{
    public function definition(): array
    {
        return ['team_id' => Team::factory(), 'title' => fake()->sentence(3)];
    }
}
