<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::factory()->create([
            'name' => 'PIC User',
            'email' => 'pic@ewindo.com',
            'password' => bcrypt('password'),
            'role' => 'PIC',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'QMS User',
            'email' => 'qms@ewindo.com',
            'password' => bcrypt('password'),
            'role' => 'QMS',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Staff User',
            'email' => 'staff@ewindo.com',
            'password' => bcrypt('password'),
            'role' => 'Staff',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Manager User',
            'email' => 'manager@ewindo.com',
            'password' => bcrypt('password'),
            'role' => 'Manager',
        ]);
    }
}
