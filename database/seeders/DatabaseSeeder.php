<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;
use App\Models\User;
use App\Models\Produk;
use App\Models\PesananKatalog;
use App\Models\PesananCustom;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // Admin Produk
        User::create([
            'username' => 'adminproduk',
            'email' => 'admin@flowries.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin produk'
        ]);

        // Satu contoh produk
        Produk::create([
            'nama_produk' => 'Buket Mawar Merah',
            'deskripsi' => 'Buket mawar merah dengan pita pink elegan.',
            'harga' => 250000,
            'stok' => 10,
            'kategori' => 'buket',
            'gambar' => 'buket.jpg'
        ]);

        // 5 Pesanan Katalog Dummy
        for ($i = 0; $i < 5; $i++) {
            PesananKatalog::create([
                'produk_id' => 1,
                'nama_pelanggan' => $faker->name(),
                'nomor_telepon' => $faker->phoneNumber(),
                'jumlah' => $faker->numberBetween(1, 3),
                'total' => $faker->numberBetween(100000, 400000),
                'bukti_pembayaran' => 'bukti.jpg',
                'status' => $faker->randomElement(['Pesanan Diterima', 'Pesanan Diproses', 'Pesanan Selesai']),
            ]);
        }

        // 5 Pesanan Custom Dummy
        for ($i = 0; $i < 5; $i++) {
            PesananCustom::create([
                'nama_pelanggan' => $faker->name(),
                'nomor_telepon' => $faker->phoneNumber(),
                'ukuran_buket' => $faker->randomElement(['Small', 'Medium', 'Large']),
                'bunga' => $faker->randomElement(['Mawar', 'Tulip', 'Lili']),
                'filler' => $faker->randomElement(['Baby breath', 'Statice']),
                'daun' => $faker->randomElement(['Eucalyptus', 'Ruscus']),
                'kartu_ucapan' => $faker->sentence(),
                'harga' => $faker->numberBetween(150000, 300000),
                'bukti_pembayaran' => 'bukti.jpg',
                'status' => $faker->randomElement(['Pesanan Diterima', 'Pesanan Diproses', 'Pesanan Selesai']),
            ]);
        }
    }
}
