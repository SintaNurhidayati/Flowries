<?php
// [file name]: database/seeders/UserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // KOSONGKAN TABEL DULU sebelum insert
        DB::table('users')->truncate();

        // User default untuk testing
        $users = [
            [
                'name' => 'Admin Utama',
                'email' => 'admin@flowries.com',
                'password' => Hash::make('password'),
                'role' => 'admin_user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Manager Produk',
                'email' => 'produk@flowries.com', 
                'password' => Hash::make('password'),
                'role' => 'admin_produk',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@email.com',
                'password' => Hash::make('password'),
                'role' => 'pembeli',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sari Dewi',
                'email' => 'sari@email.com',
                'password' => Hash::make('password'), 
                'role' => 'pembeli',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Rina Melati',
                'email' => 'rina@email.com',
                'password' => Hash::make('password'),
                'role' => 'pembeli',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        $this->command->info('Berhasil menambahkan 5 user sample!');
    }
}