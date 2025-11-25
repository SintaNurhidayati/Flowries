<!-- [file name]: resources/views/pembayaran.blade.php -->
@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-flowries-pink to-flowries-purple p-8 text-white">
            <h1 class="text-3xl font-bold mb-2">Checkout Pembayaran</h1>
            <p class="text-pink-100">Lengkapi informasi pembayaran Anda</p>
        </div>

        <div class="p-8">
            <!-- Di mana pun ada $keranjang_list, ganti dengan $items -->

            @foreach($items as $item)
            <div class="bg-white rounded-xl p-4 mb-4 border border-gray-200">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-pink-100 to-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-flower text-flowries-pink"></i>
                    </div>
                    <div class="flex-grow">
                        <h4 class="font-semibold text-gray-800">{{ $item->produk->nama_buket }}</h4>
                        <p class="text-gray-600 text-sm">Quantity: {{ $item->quantity }}</p>
                    </div>
                    <span class="text-lg font-bold text-flowries-pink">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </span>
                </div>
            </div>
            @endforeach

            <!-- Payment Form -->
            <form action="{{ route('simpan.pembayaran') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Customer Information -->
                    <div class="space-y-6">
                        <h3 class="text-xl font-semibold text-gray-800">Informasi Pelanggan</h3>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Nama Lengkap</label>
                            <input type="text" name="nama_pengguna" value="{{ session('user_name') }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition duration-300"
                                placeholder="Masukkan nama lengkap">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Metode Pembayaran</label>
                            <select name="metode_pembayaran" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition duration-300">
                                <option value="">Pilih Metode Pembayaran</option>
                                @foreach($metode_list as $metode)
                                <option value="{{ $metode }}">{{ $metode }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Payment Details -->
                    <div class="space-y-6">
                        <h3 class="text-xl font-semibold text-gray-800">Detail Pembayaran</h3>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Total Pembayaran</label>
                            <input type="number" name="total_pembayaran" value="{{ $total_keranjang }}" readonly
                                class="w-full px-4 py-3 border border-gray-300 bg-gray-100 rounded-xl font-bold text-flowries-pink">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Bukti Pembayaran</label>
                            <input type="file" name="bukti_pembayaran"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition duration-300"
                                accept="image/*">
                            <p class="text-sm text-gray-500 mt-2">Upload bukti transfer atau pembayaran (opsional)</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-between items-center pt-8 mt-8 border-t border-gray-200">
                    <a href="{{ route('keranjang.index') }}"
                        class="bg-gray-500 text-white px-8 py-3 rounded-xl hover:bg-gray-600 transition duration-300 font-semibold">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Keranjang
                    </a>

                    <button type="submit"
                        class="bg-gradient-to-r from-flowries-pink to-flowries-purple text-white px-8 py-3 rounded-xl hover:shadow-lg transition duration-300 font-semibold">
                        <i class="fas fa-credit-card mr-2"></i>Proses Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Payment Instructions -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mt-8">
        <h3 class="text-xl font-semibold text-gray-800 mb-6">Instruksi Pembayaran</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center p-6 bg-blue-50 rounded-xl border border-blue-200">
                <i class="fas fa-university text-blue-500 text-3xl mb-4"></i>
                <h4 class="font-semibold text-gray-800 mb-2">Transfer Bank</h4>
                <p class="text-gray-600 text-sm">BCA: 123-456-7890<br>a.n. Flowries Bouquets</p>
            </div>
            <div class="text-center p-6 bg-green-50 rounded-xl border border-green-200">
                <i class="fas fa-mobile-alt text-green-500 text-3xl mb-4"></i>
                <h4 class="font-semibold text-gray-800 mb-2">E-Wallet</h4>
                <p class="text-gray-600 text-sm">Gopay, OVO, Dana<br>0812-3456-7890</p>
            </div>
            <div class="text-center p-6 bg-purple-50 rounded-xl border border-purple-200">
                <i class="fas fa-credit-card text-purple-500 text-3xl mb-4"></i>
                <h4 class="font-semibold text-gray-800 mb-2">Kartu Kredit</h4>
                <p class="text-gray-600 text-sm">Visa, MasterCard<br>Pay with security</p>
            </div>
        </div>
    </div>
</div>
@endsection



<!-- <!DOCTYPE html>
<html>
<head>
    <title>Formulir Pembayaran</title>
</head>
<body>
    <h2>Formulir Pembayaran</h2>

    <form action="{{ route('simpan.pembayaran') }}" method="POST">
        @csrf

        <label>Nama Pengguna:</label><br>
        <input type="text" name="nama_pengguna" required><br><br>

        <label>Metode Pembayaran:</label><br>
        <select name="metode_pembayaran" required>
            @foreach($metode_list as $metode)
                <option value="{{ $metode }}">{{ $metode }}</option>
            @endforeach
        </select><br><br>

        <label>Total Pembayaran (Rp):</label><br>
        <input type="number" name="total_pembayaran" required><br><br>

        <label>Upload Bukti Pembayaran:</label><br>
        <input type="file" name="bukti_pembayaran"><br><br>

        <button type="submit">Simpan Pembayaran</button>
    </form>

    <br>
    <a href="{{ route('riwayat.pembayaran') }}">Lihat Riwayat Pembayaran</a>
</body>
</html> -->