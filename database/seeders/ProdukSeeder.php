<?php
// database/seeders/ProdukSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        // NONAKTIFKAN FOREIGN KEY CHECKS
        Schema::disableForeignKeyConstraints();
        
        // Hapus data tanpa truncate
        DB::table('produks')->delete();
        
        // AKTIFKAN KEMBALI FOREIGN KEY CHECKS
        Schema::enableForeignKeyConstraints();

        // Data produk real untuk toko bunga
        $produks = [
            [
                'nama_buket' => 'Buket Mawar Merah Romantis',
                'deskripsi' => 'Buket mawar merah segar yang sempurna untuk mengungkapkan rasa cinta. Setiap mawar dipilih dengan kualitas terbaik dan dikemas dengan elegan.',
                'harga' => 350000,
                'kategori' => 'Romance',
                'stok' => 15,
                'gambar' => 'buket-mawar-merah.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_buket' => 'Buket Lily Putih Elegan', 
                'deskripsi' => 'Buket lily putih yang elegan dan berkelas, cocok untuk anniversary atau acara formal. Memberikan kesan mewah dan sophisticated.',
                'harga' => 450000,
                'kategori' => 'Anniversary',
                'stok' => 10,
                'gambar' => 'buket-lily-putih.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_buket' => 'Buket Tulip Cerah Ceria',
                'deskripsi' => 'Buket tulip warna-warni yang ceria dan fresh, perfect untuk ulang tahun atau congratulation. Membawa keceriaan dalam setiap moment.',
                'harga' => 280000,
                'kategori' => 'Birthday',
                'stok' => 20,
                'gambar' => 'buket-tulip-cerah.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_buket' => 'Buket Anggrek Ungu Eksklusif',
                'deskripsi' => 'Buket anggrek ungu yang eksklusif dan langka, menunjukkan perhatian khusus untuk orang terkasih. Kualitas premium dengan tampilan mewah.',
                'harga' => 550000,
                'kategori' => 'Wedding',
                'stok' => 8,
                'gambar' => 'buket-anggrek-ungu.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_buket' => 'Buket Carnation Pastel Soft',
                'deskripsi' => 'Buket carnation dengan warna pastel yang soft dan menenangkan. Cocok untuk teman, keluarga, atau ungkapan terima kasih.',
                'harga' => 220000,
                'kategori' => 'Friendship',
                'stok' => 25,
                'gambar' => 'buket-carnation-pastel.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Tambahkan lebih banyak produk jika perlu
            [
                'nama_buket' => 'Buket Sunflower Cerah',
                'deskripsi' => 'Buket bunga matahari yang cerah dan energik, sempurna untuk menyemangati seseorang atau merayakan kesuksesan.',
                'harga' => 320000,
                'kategori' => 'Congratulations',
                'stok' => 12,
                'gambar' => 'buket-sunflower.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_buket' => 'Buket Baby Breath Minimalis',
                'deskripsi' => 'Buket baby breath yang minimalis dan cantik, memberikan kesan sederhana namun elegan. Cocok untuk segala occasion.',
                'harga' => 180000,
                'kategori' => 'General',
                'stok' => 30,
                'gambar' => 'buket-baby-breath.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        foreach ($produks as $produk) {
            Produk::create($produk);
        }

        $this->command->info('Berhasil menambahkan ' . count($produks) . ' produk sample!');
    }
}