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
        User::updateOrCreate([
            'name' => 'admin',
            'full_name' => 'Administrator',
            'password' => 'admin123',
            'role' => 'admin',
        ]);

        User::updateOrCreate([
            'name' => 'petugas',
            'full_name' => 'Petugas Trip',
            'password' => 'petugas123',
            'role' => 'petugas',
        ]);
    }
}
