<?php

namespace Database\Factories;

use App\Models\Developer;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeviceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'developer_id' => Developer::factory(),
            'device_id' => $this->faker->uuid(),
            'device_name' => $this->faker->word() . ' ' . $this->faker->randomElement(['Laptop', 'Desktop', 'Workstation']),
            'mac_address' => $this->faker->macAddress(),
            'ip_address' => $this->faker->ipv4(),
            'is_approved' => $this->faker->boolean(80), // 80% approved
            'last_seen' => $this->faker->dateTimeThisMonth(),
        ];
    }
}