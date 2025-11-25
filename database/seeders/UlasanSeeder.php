<?php
// [file name]: database/seeders/UlasanSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ulasan;

class UlasanSeeder extends Seeder
{
    public function run(): void
    {
        // Generate sample reviews
        Ulasan::factory(25)->highRating()->create();
        Ulasan::factory(5)->lowRating()->create();
    }
}