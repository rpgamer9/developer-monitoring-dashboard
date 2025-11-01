<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class DeveloperFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'gitlab_user_id' => $this->faker->randomNumber(5),
            'is_active' => true,
            'last_activity' => $this->faker->dateTimeThisMonth(),
        ];
    }
}