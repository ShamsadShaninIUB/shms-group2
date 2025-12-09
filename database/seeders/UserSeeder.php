<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create Admin User
        User::create([
            'name' => 'System Administrator',
            'email' => 'admin@smarthealth.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Create Doctor Users
        User::create([
            'name' => 'Dr. Ahmed Khan',
            'email' => 'ahmed@hospital.com',
            'password' => Hash::make('password123'),
            'role' => 'doctor',
            'profile_id' => 'D-001',
        ]);

        User::create([
            'name' => 'Dr. Sarah Rahman',
            'email' => 'sarah@hospital.com',
            'password' => Hash::make('password123'),
            'role' => 'doctor',
            'profile_id' => 'D-002',
        ]);

        User::create([
            'name' => 'Dr. Rafiqul Islam',
            'email' => 'rafiq@hospital.com',
            'password' => Hash::make('password123'),
            'role' => 'doctor',
            'profile_id' => 'D-003',
        ]);

        // Create Patient Users
        User::create([
            'name' => 'Rahim Uddin',
            'email' => 'rahim@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'patient',
            'profile_id' => 'P-001',
        ]);

        User::create([
            'name' => 'Fatima Begum',
            'email' => 'fatima@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'patient',
            'profile_id' => 'P-002',
        ]);

        User::create([
            'name' => 'Karim Mia',
            'email' => 'karim@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'patient',
            'profile_id' => 'P-003',
        ]);

        // Create Lab Technician Users
        User::create([
            'name' => 'Tanvir Hasan',
            'email' => 'tanvir@lab.com',
            'password' => Hash::make('password123'),
            'role' => 'lab',
            'profile_id' => 'S-001',
        ]);

        User::create([
            'name' => 'Nusrat Jahan',
            'email' => 'nusrat@lab.com',
            'password' => Hash::make('password123'),
            'role' => 'lab',
            'profile_id' => 'S-002',
        ]);

        // Create Pharmacy User
        User::create([
            'name' => 'Pharmacy Staff',
            'email' => 'pharmacy@hospital.com',
            'password' => Hash::make('password123'),
            'role' => 'pharmacy',
        ]);

        // Create Receptionist User
        User::create([
            'name' => 'Receptionist',
            'email' => 'reception@hospital.com',
            'password' => Hash::make('password123'),
            'role' => 'reception',
        ]);
    }
}
