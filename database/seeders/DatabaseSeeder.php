<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Staff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // -------------------------
        // STUDENT ACCOUNT
        // -------------------------
        Student::updateOrCreate(
            ['email' => 'student@test.com'], // UNIQUE lookup
            [
                'student_id' => '2025-0001',
                'name' => 'Test Student',
                'password' => Hash::make('password123'),
            ]
        );

        // -------------------------
        // STAFF ACCOUNT
        // -------------------------
        Staff::updateOrCreate(
            ['email' => 'staff@test.com'], // UNIQUE lookup
            [
                'staff_id' => 'S-2025-001',
                'name' => 'Test Staff',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
