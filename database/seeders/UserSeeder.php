<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'password' => Hash::make('123'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Petugas',
            'username' => 'petugas',
            'password' => Hash::make('123'),
            'role' => 'petugas'
        ]);

        User::create([
            'name' => 'Owner',
            'username' => 'owner',
            'password' => Hash::make('123'),
            'role' => 'owner'
        ]);
    }
}
