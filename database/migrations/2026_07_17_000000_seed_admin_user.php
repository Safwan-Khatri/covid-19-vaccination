<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\VaccineType;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Optional: cleanup on rollback
        User::where('email', 'admin@covid.com')->delete();
    }
};
