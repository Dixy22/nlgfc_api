<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use App\Models\LocalAuthority;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LocalAuthoritySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authorities = [
            ['name' => 'Blantyre City Council'],
            ['name' => 'Lilongwe City Council'],
            ['name' => 'Mzuzu City Council'],
            ['name' => 'Zomba City Council'],
            ['name' => 'Balaka District Council'],
            ['name' => 'Chikwawa District Council'],
            ['name' => 'Chiradzulu District Council'],
            ['name' => 'Chitipa District Council'],
            ['name' => 'Dedza District Council'],
            ['name' => 'Dowa District Council'],
            ['name' => 'Karonga District Council'],
            ['name' => 'Kasungu District Council'],
            ['name' => 'Likoma District Council'],
            ['name' => 'Machinga District Council'],
            ['name' => 'Mangochi District Council'],
            ['name' => 'Mchinji District Council'],
            ['name' => 'Mulanje District Council'],
            ['name' => 'Mwanza District Council'],
            ['name' => 'Mzimba District Council'],
            ['name' => 'Neno District Council'],
            ['name' => 'Nkhata Bay District Council'],
            ['name' => 'Nkhotakota District Council'],
            ['name' => 'Nsanje District Council'],
            ['name' => 'Ntcheu District Council'],
            ['name' => 'Ntchisi District Council'],
            ['name' => 'Phalombe District Council'],
            ['name' => 'Rumphi District Council'],
            ['name' => 'Salima District Council'],
            ['name' => 'Thyolo District Council'],
            ['name' => 'Zomba District Council'],
        ];

        foreach ($authorities as $authority) {
            LocalAuthority::create([
                'name' => $authority['name'],
                'slug' => Str::slug($authority['name']),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
