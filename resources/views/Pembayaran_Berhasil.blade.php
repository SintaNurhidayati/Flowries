@extends('layouts.app')

@section('title', 'Pembayaran Berhasil')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden text-center">
        <!-- Success Header -->
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-8 text-white">
            <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold mb-2">Pembayaran Berhasil!</h1>
            <p class="text-green-100">Terima kasih telah berbelanja di Flowries Bouquets</p>
        </div>

        <!-- Order Details -->
        <div class="p-8">
            <div class="bg-green-50 border border-green-200 rounded-xl p-6 mb-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Detail Pesanan</h2>
                <div class="space-y-3 text-left">
                    <div class="flex justify-between">
                        <span class="text-gray-600">No. Transaksi:</span>
                        <span class="font-semibold">#{{ $pembayaran->id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Nama:</span>
                        <span class="font-semibold">{{ $pembayaran->nama_pengguna }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Metode:</span>
                        <span class="font-semibold">{{ $pembayaran->metode_pembayaran }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total:</span>
                        <span class="font-semibold text-green-600">Rp {{ number_format($pembayaran->total_pembayaran, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span class="font-semibold bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">
                            {{ ucfirst($pembayaran->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Next Steps -->
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Langkah Selanjutnya</h3>
                <div class="space-y-2 text-sm text-gray-600 text-left">
                    <p><i class="fas fa-clock text-blue-500 mr-2"></i>Pesanan Anda akan diproses dalam 1x24 jam</p>
                    <p><i class="fas fa-truck text-blue-500 mr-2"></i>Anda akan mendapat notifikasi pengiriman</p>
                    <p><i class="fas fa-star text-blue-500 mr-2"></i>Jangan lupa beri ulasan setelah menerima produk</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('riwayat.pembayaran') }}" 
                   class="bg-gradient-to-r from-flowries-pink to-flowries-purple text-white px-8 py-3 rounded-xl hover:shadow-lg transition duration-300 font-semibold">
                    <i class="fas fa-history mr-2"></i>Lihat Riwayat
                </a>
                <a href="{{ route('produk.index') }}" 
                   class="bg-gray-500 text-white px-8 py-3 rounded-xl hover:bg-gray-600 transition duration-300 font-semibold">
                    <i class="fas fa-store mr-2"></i>Belanja Lagi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection


<!-- <!DOCTYPE html>
<html>
<head>
    <title>Pembayaran Berhasil</title>
</head>
<body>
    <h2>Terima kasih, {{ $pembayaran['nama_pengguna'] }}!</h2>
    <p>Metode Pembayaran: {{ $pembayaran['metode_pembayaran'] }}</p>
    <p>Total Pembayaran: Rp {{ number_format($pembayaran['total_pembayaran'], 0, ',', '.') }}</p>
    <p>Status: {{ $pembayaran['status'] }}</p>

    <a href="{{ route('riwayat.pembayaran') }}">Lihat Riwayat Pembayaran</a>
</body>
</html> -->
