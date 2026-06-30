<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CovidDataSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Clear existing data
        DB::table('appointments')->truncate();
        DB::table('vaccine_types')->truncate();
        DB::table('hospitals')->truncate();
        DB::table('users')->truncate();
        DB::table('sessions')->truncate();

        // Insert Users
        DB::table('users')->insert([
            [
                'id' => 1,
                'name' => 'admin',
                'email' => 'admin@covid.com',
                'password' => '$2y$12$xsLZcX9XTszLg0xDAQMYtuT2SxSOlwMs1ggkefH3KeDVUY3u8EhMq',
                'role' => 'admin',
                'address' => 'Admin Address',
                'phone' => '1234567890',
                'created_at' => '2025-09-02 10:19:20',
                'updated_at' => '2025-09-02 10:19:20',
            ],
            [
                'id' => 2,
                'name' => 'Safwan',
                'email' => 'safwanirfan0.0@gmail.com',
                'password' => '$2y$12$Pn1wqg4BYiOgsKtc49yK5esB0MzBcvIU2R.HYSfh5sSPrMI0BxaJ6',
                'role' => 'patient',
                'address' => 'karachi',
                'phone' => '03211154351',
                'created_at' => '2025-09-02 15:11:23',
                'updated_at' => '2025-09-04 13:59:01',
            ],
            [
                'id' => 3,
                'name' => 'Jinnah Hospital',
                'email' => 'jinnah12@gmail.com',
                'password' => '$2y$12$ZmvskawIIqYtbC/Ho1Yzf.m6PwM5mdT8h5K8QK5./n5.o/KOBBtJm',
                'role' => 'hospital',
                'address' => 'ABCD ROAD KARACHI',
                'phone' => '03657654867',
                'created_at' => '2025-09-04 13:46:21',
                'updated_at' => '2025-09-04 13:46:21',
            ],
            [
                'id' => 4,
                'name' => 'Sikander',
                'email' => 'sikander67@gmail.com',
                'password' => '$2y$12$76mKrdQ049wZ5U.2Px4LeuANWsIjLgdXh7EH0ZDG5pOUcEcx9sfKC',
                'role' => 'patient',
                'address' => 'karachi',
                'phone' => '03348590542',
                'date_of_birth' => '2005-09-29',
                'created_at' => '2025-09-12 14:36:48',
                'updated_at' => '2025-09-12 14:36:48',
            ],
            [
                'id' => 5,
                'name' => '\'',
                'email' => 'a@gmail.com',
                'password' => '$2y$12$fWdbwhI/dzfrio8IAakjIuRMnwUVlSriV7fInXDdPMumgmVFzcGDG',
                'role' => 'patient',
                'address' => '.......',
                'phone' => '123213213',
                'date_of_birth' => '2000-01-01',
                'created_at' => '2025-09-18 01:27:36',
                'updated_at' => '2025-09-18 01:29:40',
            ],
            [
                'id' => 6,
                'name' => 'Atif',
                'email' => 'atif@gmail.com',
                'password' => '$2y$12$E3e4bPfKTYqsgWHkJIiF/.NcGjXH/CvdW.LLqOYc0hLSBOUNwXJ2i',
                'role' => 'hospital',
                'address' => 'karachi',
                'phone' => '123456565',
                'created_at' => '2025-09-18 01:30:56',
                'updated_at' => '2025-09-18 01:30:56',
            ],
            [
                'id' => 7,
                'name' => 'Hafsan',
                'email' => 'hafsan12@gmail.com',
                'password' => '$2y$12$5d8h3wURAsCuwxgZcbxBIuy8je2GFtVsJ4ihyYzTXHSGPh96mDAme',
                'role' => 'patient',
                'address' => 'ABCD ROAD KARACHI',
                'phone' => '2432454543',
                'date_of_birth' => '2000-07-04',
                'created_at' => '2025-09-18 02:00:45',
                'updated_at' => '2025-09-18 02:00:45',
            ],
            [
                'id' => 8,
                'name' => 'abc',
                'email' => 'abc@gmail.com',
                'password' => '$2y$12$J3BiWTkfK0aS69i7xWCY0.b.ysMCmAJdHC4i8gQOPprDqpxKnMTbO',
                'role' => 'hospital',
                'address' => 'karachi',
                'phone' => '03348590542',
                'created_at' => '2025-09-19 01:25:20',
                'updated_at' => '2025-09-19 01:25:20',
            ],
            [
                'id' => 9,
                'name' => 'hafsan',
                'email' => 'hafsan0.0@gmail.com',
                'password' => '$2y$12$C5KmXShgcHV6hAEtno7SL.8JwsaZBjv5Rne0gwvBoHr/1rqC3X2Qm',
                'role' => 'patient',
                'address' => 'karachi',
                'phone' => '03211154673',
                'date_of_birth' => '2005-12-25',
                'created_at' => '2025-09-19 01:34:17',
                'updated_at' => '2025-09-19 01:42:12',
            ],
        ]);

        // Insert Hospitals
        DB::table('hospitals')->insert([
            [
                'id' => 1,
                'name' => 'Jinnah Hospital',
                'address' => 'ABCD ROAD KARACHI',
                'location' => 'Karachi',
                'user_id' => 3,
                'is_approved' => 1,
                'phone' => '03654876549',
                'email' => 'jinnah12@gmail.com',
                'created_at' => '2025-09-04 13:46:21',
                'updated_at' => '2025-09-04 13:48:24',
            ],
            [
                'id' => 2,
                'name' => 'Atif',
                'address' => 'karachi',
                'location' => 'kar, sindh - 00988',
                'user_id' => 6,
                'is_approved' => 1,
                'phone' => '123456565',
                'email' => 'atif@gmail.com',
                'created_at' => '2025-09-18 01:30:56',
                'updated_at' => '2025-09-19 01:19:08',
            ],
        ]);

        // Insert Vaccine Types
        DB::table('vaccine_types')->insert([
            [
                'id' => 1,
                'name' => 'Pfizer-BioNTech',
                'description' => 'mRNA vaccine, 2 doses required',
                'is_available' => 0,
                'doses_required' => 2,
                'created_at' => '2025-09-02 10:19:20',
                'updated_at' => '2025-09-19 01:18:42',
            ],
            [
                'id' => 2,
                'name' => 'Moderna',
                'description' => 'mRNA vaccine, 2 doses required',
                'is_available' => 1,
                'doses_required' => 2,
                'created_at' => '2025-09-02 10:19:20',
                'updated_at' => '2025-09-02 10:19:20',
            ],
            [
                'id' => 3,
                'name' => 'AstraZeneca',
                'description' => 'Viral vector vaccine, 2 doses required',
                'is_available' => 1,
                'doses_required' => 2,
                'created_at' => '2025-09-02 10:19:20',
                'updated_at' => '2025-09-02 10:19:20',
            ],
            [
                'id' => 4,
                'name' => 'Johnson & Johnson',
                'description' => 'Viral vector vaccine, 1 dose required',
                'is_available' => 1,
                'doses_required' => 1,
                'created_at' => '2025-09-02 10:19:20',
                'updated_at' => '2025-09-02 10:19:20',
            ],
            [
                'id' => 5,
                'name' => 'Covishield',
                'description' => 'Viral vector vaccine, 2 doses required',
                'is_available' => 1,
                'doses_required' => 2,
                'created_at' => '2025-09-02 10:19:20',
                'updated_at' => '2025-09-02 10:19:20',
            ],
        ]);

        // Insert Appointments
        DB::table('appointments')->insert([
            [
                'id' => 1,
                'patient_id' => 4,
                'hospital_id' => 1,
                'appointment_time' => '2025-09-14 11:30:00',
                'status' => 'approved',
                'type' => 'test',
                'notes' => null,
                'vaccine_type_id' => null,
                'created_at' => '2025-09-12 14:43:13',
                'updated_at' => '2025-09-18 02:22:20',
            ],
            [
                'id' => 2,
                'patient_id' => 4,
                'hospital_id' => 1,
                'appointment_time' => '2025-09-14 11:30:00',
                'status' => 'approved',
                'type' => 'vaccination',
                'notes' => null,
                'vaccine_type_id' => 3,
                'created_at' => '2025-09-12 14:44:40',
                'updated_at' => '2025-09-19 01:27:52',
            ],
            [
                'id' => 3,
                'patient_id' => 5,
                'hospital_id' => 1,
                'appointment_time' => '2025-09-19 12:34:00',
                'status' => 'approved',
                'type' => 'vaccination',
                'notes' => 'testing',
                'vaccine_type_id' => 2,
                'created_at' => '2025-09-18 01:33:26',
                'updated_at' => '2025-09-18 01:37:16',
            ],
            [
                'id' => 4,
                'patient_id' => 9,
                'hospital_id' => 1,
                'appointment_time' => '2025-09-19 11:39:00',
                'status' => 'rejected',
                'type' => 'vaccination',
                'notes' => null,
                'vaccine_type_id' => 3,
                'created_at' => '2025-09-19 01:40:00',
                'updated_at' => '2025-09-19 09:11:52',
            ],
        ]);

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}

