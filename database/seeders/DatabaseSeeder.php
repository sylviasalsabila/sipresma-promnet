<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin TU Prodi',
            'email' => 'admin@sipresma.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Yogi Prasetyo, S.Kom., M.Kom.',
            'email' => 'dosen@sipresma.test',
            'password' => Hash::make('password'),
            'role' => 'dosen',
        ]);

        User::create([
            'name' => 'Sylvia Amanda',
            'email' => 'mahasiswa@sipresma.test',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);
    }
}