<?php

namespace Database\Factories;

use App\Models\Developer;
use App\Models\Repository;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeveloperActivityFactory extends Factory
{
    public function definition(): array
    {
        $activityTypes = ['clone', 'pull', 'push', 'copy', 'unauthorized_access'];
        $riskLevels = ['low', 'medium', 'high'];
        
        return [
            'developer_id' => Developer::factory(),
            'repository_id' => Repository::factory(),
            'activity_type' => $this->faker->randomElement($activityTypes),
            'description' => $this->faker->sentence(),
            'ip_address' => $this->faker->ipv4(),
            'device_id' => $this->faker->uuid(),
            'risk_level' => $this->faker->randomElement($riskLevels),
            'is_suspicious' => $this->faker->boolean(20), // 20% suspicious
            'metadata' => [
                'repository' => $this->faker->url(),
                'branch' => $this->faker->randomElement(['main', 'develop', 'feature']),
                'timestamp' => $this->faker->dateTimeThisMonth()->format('Y-m-d H:i:s'),
            ],
        ];
    }
}