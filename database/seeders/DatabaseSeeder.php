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
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '1234567890',
                'address' => 'Admin Address',
            ]
        );

        // Create vaccine types
        $vaccines = [
            ['name' => 'Pfizer-BioNTech', 'description' => 'mRNA vaccine, 2 doses required', 'doses_required' => 2],
            ['name' => 'Moderna', 'description' => 'mRNA vaccine, 2 doses required', 'doses_required' => 2],
            ['name' => 'AstraZeneca', 'description' => 'Viral vector vaccine, 2 doses required', 'doses_required' => 2],
            ['name' => 'Johnson & Johnson', 'description' => 'Viral vector vaccine, 1 dose required', 'doses_required' => 1],
            ['name' => 'Covishield', 'description' => 'Viral vector vaccine, 2 doses required', 'doses_required' => 2],
        ];

        foreach ($vaccines as $vaccine) {
            VaccineType::updateOrCreate(
                ['name' => $vaccine['name']],
                [
                    'description' => $vaccine['description'],
                    'is_available' => true,
                    'doses_required' => $vaccine['doses_required'],
                ]
            );
        }
    }
}

