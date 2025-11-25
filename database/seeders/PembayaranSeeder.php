<?php
// [file name]: database/seeders/PembayaranSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pembayaran;

class PembayaranSeeder extends Seeder
{
    public function run(): void
    {
        // HAPUS baris yang error, ganti dengan:
        
        // Generate sample payments - versi sederhana
        Pembayaran::factory(15)->create();
        
        // Atau tanpa factory method yang error
        // Pembayaran::factory(20)->create();
        // Pembayaran::factory(5)->create(['status' => 'selesai']);
        // Pembayaran::factory(3)->create(['status' => 'menunggu']);
    }
}