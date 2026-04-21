<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Petugas QC
        User::create([
            'name' => 'Admin Petugas QC',
            'email' => 'admin@telkom.com',
            'username' => 'admin',
            'password' => Hash::make('admin'),
        ]);

        // Petugas Lapangan
        User::create([
            'name' => 'Waspang Petugas Lapangan',
            'email' => 'waspang@telkom.com',
            'username' => 'waspang',
            'password' => Hash::make('12345'),
        ]);
    }
}
