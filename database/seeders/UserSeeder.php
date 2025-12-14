<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create test student
        DB::table('students')->insert([
            'student_id' => '2025-0001',
            'name' => 'Raf',
            'email' => 'leafarnawacil@gmail.com',
            'password' => Hash::make('pass123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create test staff
        DB::table(table: 'staff')->insert([
            'name' => 'Jessa',
            'email' => 'jessa@gmail.com',
            'password' => Hash::make('ad123'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
