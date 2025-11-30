<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    // Admin
    \App\Models\User::factory()->create([
        'name' => 'Admin',
        'email' => 'admin@toko.com',
        'role' => 'admin',
        'password' => bcrypt('12345678'),
    ]);
    
    // Manajer
    \App\Models\User::factory()->create([
        'name' => 'Manager',
        'email' => 'Manager@toko.com',
        'role' => 'manager',
        'password' => bcrypt('12345678'),
    ]);

    // Karyawan
    \App\Models\User::factory()->create([
        'name' => 'Karyawan',
        'email' => 'Karyawan@toko.com',
        'role' => 'employee',
        'password' => bcrypt('12345678'),
    ]);
}
}