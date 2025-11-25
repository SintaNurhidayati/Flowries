@extends('layouts.app')

@section('title', 'Katalog Buket Bunga')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Section -->
    <div class="text-center mb-12 pt-8">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
            Beautiful Bouquets for 
            <span class="bg-gradient-to-r from-flowries-pink to-flowries-purple bg-clip-text text-transparent">Special Moments</span>
        </h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Temukan buket bunga sempurna untuk setiap momen spesial dalam hidup Anda. 
            Kualitas premium dengan sentuhan elegan.
        </p>
    </div>

    <!-- Category Filter -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Filter by Category</h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('produk.index') }}" 
               class="px-4 py-2 bg-gradient-to-r from-flowries-pink to-flowries-purple text-white rounded-full text-sm font-medium shadow-sm hover:shadow-md transition duration-300">
                All Categories
            </a>
            @foreach($kategori_list as $kategori)
            <a href="{{ route('produk.kategori', $kategori->kategori) }}" 
               class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-full text-sm font-medium hover:border-flowries-pink hover:text-flowries-pink transition duration-300">
               {{ $kategori->kategori }}
            </a>
            @endforeach
        </div>
    </div>

    <!-- Products Grid - PERBAIKAN UTAMA DI SINI -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-12">
        @forelse($produk_list as $produk)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition duration-300 group flex flex-col h-full">
            <div class="h-48 bg-gradient-to-br from-pink-50 to-purple-100 flex items-center justify-center relative overflow-hidden">
                <i class="fas fa-flower text-flowries-pink text-5xl group-hover:scale-110 transition duration-300"></i>
                <div class="absolute top-3 right-3">
                    <span class="bg-white/90 backdrop-blur-sm text-flowries-pink text-xs px-3 py-1 rounded-full font-medium shadow-sm">
                        {{ $produk->kategori }}
                    </span>
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="p-5 flex-grow flex flex-col">
                <h3 class="font-semibold text-gray-800 text-lg mb-2 group-hover:text-flowries-pink transition duration-300 line-clamp-1">
                    {{ $produk->nama_buket }}
                </h3>
                
                <p class="text-gray-600 text-sm mb-4 line-clamp-2 leading-relaxed flex-grow">
                    {{ $produk->deskripsi }}
                </p>
                
                <div class="flex items-center justify-between mb-4">
                    <span class="text-2xl font-bold text-flowries-pink">
                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    </span>
                    <span class="text-sm text-gray-500 bg-gray-100 px-2 py-1 rounded">
                        Stok: {{ $produk->stok }}
                    </span>
                </div>

                <div class="flex space-x-2 mt-auto">
                    <a href="{{ route('produk.show', $produk->id) }}" 
                       class="flex-1 bg-gray-100 text-gray-700 py-2 px-3 rounded-lg text-center text-sm font-medium hover:bg-gray-200 transition duration-300 flex items-center justify-center">
                        <i class="fas fa-eye mr-2"></i> Detail
                    </a>
                    
                    @if(session('user_id'))
                    <form action="{{ route('keranjang.store', $produk->id) }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-flowries-pink to-flowries-purple text-white py-2 px-3 rounded-lg text-sm font-medium hover:shadow-lg transition duration-300 flex items-center justify-center">
                            <i class="fas fa-cart-plus mr-2"></i> Add
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" 
                       class="flex-1 bg-gradient-to-r from-flowries-pink to-flowries-purple text-white py-2 px-3 rounded-lg text-center text-sm font-medium hover:shadow-lg transition duration-300 flex items-center justify-center">
                        <i class="fas fa-cart-plus mr-2"></i> Add
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-flower text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl text-gray-500 font-medium">No products found</h3>
            <p class="text-gray-400 mt-2">Please check back later for new arrivals.</p>
        </div>
        @endforelse
    </div>
</div>

<style>
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    /* Pastikan tinggi card konsisten */
    .grid > div {
        display: flex;
        flex-direction: column;
    }
</style>
@endsection