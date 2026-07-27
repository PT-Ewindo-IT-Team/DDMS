<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'PIC User',
            'email' => 'pic@ewindo.com',
            'password' => bcrypt('password'),
            'role' => 'PIC',
            'department' => 'hr',
            'pin' => bcrypt('123456'),
        ]);

        User::factory()->create([
            'name' => 'QMS User',
            'email' => 'qms@ewindo.com',
            'password' => bcrypt('password'),
            'role' => 'QMS',
            'department' => 'qms',
            'pin' => bcrypt('123456'),
        ]);

        User::factory()->create([
            'name' => 'Staff User',
            'email' => 'staff@ewindo.com',
            'password' => bcrypt('password'),
            'role' => 'Staff',
            'department' => 'it',
            // sengaja tanpa PIN — buat tes skenario "belum set PIN"
        ]);

        User::factory()->create([
            'name' => 'Manager User',
            'email' => 'manager@ewindo.com',
            'password' => bcrypt('password'),
            'role' => 'Manager',
            'department' => 'it',
            'pin' => bcrypt('123456'),
        ]);
    }
}
