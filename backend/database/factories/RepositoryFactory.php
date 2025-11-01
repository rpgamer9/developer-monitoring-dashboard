<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RepositoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->word() . '/' . $this->faker->word(),
            'url' => $this->faker->url(),
            'gitlab_project_id' => $this->faker->randomNumber(5),
            'description' => $this->faker->sentence(),
            'is_private' => $this->faker->boolean(70),
            'encryption_key' => $this->faker->sha256(),
        ];
    }
}