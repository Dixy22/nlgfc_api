<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'aggie.majawa@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('12345678'), // Use Hash facade instead of bcrypt()
                'is_nlgfc' => true,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Check if role exists before assigning
        if ($superAdmin && \Spatie\Permission\Models\Role::where('name', 'super_admin')->exists()) {
            $superAdmin->assignRole('super_admin');
        }
    }
}
