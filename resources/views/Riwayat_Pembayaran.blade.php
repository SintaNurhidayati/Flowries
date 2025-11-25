@extends('layouts.app')

@section('title', 'Riwayat Pembayaran - Flowries Bouquets')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8 pt-4">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-history mr-3 text-flowries-pink"></i>Riwayat Pembayaran
        </h1>
        <div class="text-sm text-gray-600 bg-gray-100 px-4 py-2 rounded-full">
            {{ $pembayaran_list->count() }} transaksi
        </div>
    </div>

    @if($pembayaran_list->count() > 0)
    <div class="space-y-6">
        @foreach($pembayaran_list as $pembayaran)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <!-- Payment Header -->
            <div class="border-b border-gray-200 p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Order #{{ $pembayaran->id }}</h3>
                        <p class="text-gray-600 text-sm mt-1">
                            {{ $pembayaran->created_at->format('d M Y H:i') }}
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-bold text-flowries-pink">
                            Rp {{ number_format($pembayaran->total_pembayaran, 0, ',', '.') }}
                        </span>
                        <div class="mt-2">
                            @if($pembayaran->status == 'selesai')
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-check-circle mr-1"></i>Selesai
                                </span>
                            @elseif($pembayaran->status == 'diproses')
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-spinner mr-1"></i>Diproses
                                </span>
                            @elseif($pembayaran->status == 'menunggu')
                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-clock mr-1"></i>Menunggu
                                </span>
                            @else
                                <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-times-circle mr-1"></i>Dibatalkan
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Details -->
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h4 class="font-semibold text-gray-800 mb-3">Detail Pembayaran</h4>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Metode Pembayaran:</span>
                                <span class="font-medium">{{ $pembayaran->metode_pembayaran }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Nama Pengguna:</span>
                                <span class="font-medium">{{ $pembayaran->nama_pengguna }}</span>
                            </div>
                            @if($pembayaran->bukti_pembayaran)
                            <div class="flex justify-between">
                                <span class="text-gray-600">Bukti Pembayaran:</span>
                                <span class="font-medium text-green-600">Tersedia</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Add Review Section - Hanya untuk status selesai -->
                    @if($pembayaran->status == 'menunggu' && !$pembayaran->ulasan)
                    <div>
                        <h4 class="font-semibold text-gray-800 mb-3">Beri Ulasan</h4>
                        <p class="text-gray-600 text-sm mb-3">Bagikan pengalaman Anda tentang produk yang dibeli</p>
                        <a href="{{ route('ulasan.create', $pembayaran->id) }}" 
                           class="inline-flex items-center bg-flowries-pink text-white px-4 py-2 rounded-lg hover:bg-pink-600 transition duration-300">
                            <i class="fas fa-star mr-2"></i>Tambah Ulasan
                        </a>
                    </div>
                    @endif
                </div>

                <!-- Ulasan yang sudah diberikan -->
                @if($pembayaran->ulasan)
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="font-semibold text-gray-800 mb-3">Ulasan Anda</h4>
                    <div class="bg-gray-50 rounded-xl p-4">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="flex text-yellow-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star{{ $i <= $pembayaran->ulasan->rating ? '' : '-o' }}"></i>
                                @endfor
                            </div>
                            <span class="text-sm text-gray-600">{{ $pembayaran->ulasan->created_at->format('d M Y') }}</span>
                        </div>
                        <p class="text-gray-700">{{ $pembayaran->ulasan->komentar }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @else
    <!-- Empty State -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
        <i class="fas fa-receipt text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-2xl text-gray-500 font-medium mb-4">Belum Ada Riwayat Pembayaran</h3>
        <p class="text-gray-400 mb-8">Mulai berbelanja dan lihat riwayat pembayaran Anda di sini.</p>
        <a href="{{ route('produk.index') }}" 
           class="bg-gradient-to-r from-flowries-pink to-flowries-purple text-white px-8 py-3 rounded-xl hover:shadow-lg transition duration-300 font-semibold text-lg">
            <i class="fas fa-store mr-3"></i>Mulai Belanja
        </a>
    </div>
    @endif
</div>
@endsection