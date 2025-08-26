<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProjectStatus;
use App\Models\FundingType;

class ProjectDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed project statuses
        $statuses = [
            ['name' => 'Current', 'slug' => 'current'],
            ['name' => 'Upcoming', 'slug' => 'upcoming'],
            ['name' => 'Past', 'slug' => 'past'],
        ];

        foreach ($statuses as $status) {
            ProjectStatus::create($status);
        }

        // Seed funding types
        $fundingTypes = [
            ['name' => 'Government Funded', 'slug' => 'government-funded'],
            ['name' => 'Donor Funded', 'slug' => 'donor-funded'],
        ];

        foreach ($fundingTypes as $type) {
            FundingType::create($type);
        }
    }
}
