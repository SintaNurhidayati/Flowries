<?php
// [file name]: database/seeders/KeranjangSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Keranjang;

class KeranjangSeeder extends Seeder
{
    public function run(): void
    {
        // Generate sample cart items
        Keranjang::factory(15)->create();
    }
}