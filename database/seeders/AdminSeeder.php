<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::firstOrCreate(
            ['email' => 'aggie.majawa@gmail.com'], // Search criteria
            [                              // Create attributes if not found
                'name' => 'Super Admin',
                'password' => bcrypt('12345678'),
                'is_nlgfc' => true,
                'is_active' => true,
                'email_verified_at' => now(), // Important for security
            ]
        )->assignRole('super_admin');
    }
}
