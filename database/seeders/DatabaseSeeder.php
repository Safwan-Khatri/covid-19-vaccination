<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\VaccineType;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@covid.com'],
            [
                'name' => 'admin',
                'password' => Hash::make('123456'),
                'role' => 'admin',
                'phone' => '1234567890',
                'address' => 'Admin Address',
            ]
        );

        // Create vaccine types
        VaccineType::create([
            'name' => 'Pfizer-BioNTech',
            'description' => 'mRNA vaccine, 2 doses required',
            'is_available' => true,
            'doses_required' => 2,
        ]);

        VaccineType::create([
            'name' => 'Moderna',
            'description' => 'mRNA vaccine, 2 doses required',
            'is_available' => true,
            'doses_required' => 2,
        ]);

        VaccineType::create([
            'name' => 'AstraZeneca',
            'description' => 'Viral vector vaccine, 2 doses required',
            'is_available' => true,
            'doses_required' => 2,
        ]);

        VaccineType::create([
            'name' => 'Johnson & Johnson',
            'description' => 'Viral vector vaccine, 1 dose required',
            'is_available' => true,
            'doses_required' => 1,
        ]);

        VaccineType::create([
            'name' => 'Covishield',
            'description' => 'Viral vector vaccine, 2 doses required',
            'is_available' => true,
            'doses_required' => 2,
        ]);
    }
}
