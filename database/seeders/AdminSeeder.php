<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (!User::where('email', 'admin@sparkleclean.com')->exists()) {
            User::create([
                'name' => 'Super Admin',
                'email' => 'admin@sparkleclean.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
            ]);
        }

        if (!User::where('email', 'staff1@sparkleclean.com')->exists()) {
            User::create([
                'name' => 'John Doe',
                'email' => 'staff1@sparkleclean.com',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'status' => 'active',
            ]);
        }
    }
}

