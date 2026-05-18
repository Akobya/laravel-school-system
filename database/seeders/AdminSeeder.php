<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
       User::create([
        'name' => 'System Admin',
        'email' => 'admin@test.com',
        'password' => Hash::make('admin123'),
        'role' => 'admin',
        'badge_id' => 'ADMIN001',
        'status' => 'active',
        'sex' => 'Male', // <--- Add this line
        'birth_date' => '1990-01-01', // Add this if you get a birth_date error next
    ]);
    }
}