<?php

namespace Database\Seeders;

use App\Models\Developer;
use App\Models\Device;
use App\Models\Repository;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample developers
        $developers = Developer::factory(5)->create();

        // Create sample devices
        foreach ($developers as $developer) {
            Device::factory()->create([
                'developer_id' => $developer->id,
                'is_approved' => true
            ]);
        }

        // Create sample repositories
        Repository::factory(3)->create();

        // Create sample activities
        \App\Models\DeveloperActivity::factory(50)->create();
    }
}