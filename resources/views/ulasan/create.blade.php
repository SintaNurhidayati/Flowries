@extends('layouts.app')

@section('title', 'Beri Ulasan - Flowries Bouquets')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-star mr-3 text-yellow-400"></i>Beri Ulasan
        </h1>
        <p class="text-gray-600 mt-2">Bagikan pengalaman Anda tentang produk yang dibeli</p>
    </div>

    <!-- Product Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex items-center space-x-4">
            @if($pembayaran->produk->gambar)
            <img src="{{ asset('storage/' . $pembayaran->produk->gambar) }}" 
                 alt="{{ $pembayaran->produk->nama }}"
                 class="w-20 h-20 object-cover rounded-xl">
            @else
            <div class="w-20 h-20 bg-gray-200 rounded-xl flex items-center justify-center">
                <i class="fas fa-image text-gray-400 text-2xl"></i>
            </div>
            @endif
            <div>
                <h3 class="text-xl font-semibold text-gray-800">{{ $pembayaran->produk->nama }}</h3>
                <p class="text-gray-600">Order #{{ $pembayaran->id }}</p>
                <p class="text-flowries-pink font-semibold mt-1">
                    Rp {{ number_format($pembayaran->total_pembayaran, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Review Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('ulasan.store') }}" method="POST">
            @csrf
            <input type="hidden" name="pembayaran_id" value="{{ $pembayaran->id }}">
            <input type="hidden" name="produk_id" value="{{ $pembayaran->produk_id }}">

            <!-- Rating -->
            <div class="mb-6">
                <label class="block text-lg font-semibold text-gray-800 mb-4">
                    Berikan Rating <span class="text-red-500">*</span>
                </label>
                <div class="flex justify-center space-x-2" id="rating-stars">
                    @for($i = 1; $i <= 5; $i++)
                    <button type="button" 
                            class="text-4xl transition duration-300 rating-star"
                            data-rating="{{ $i }}"
                            onclick="setRating({{ $i }})">
                        ⭐
                    </button>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="selected-rating" required>
                <div class="text-center mt-2">
                    <span id="rating-text" class="text-gray-600">Pilih rating dari 1-5 bintang</span>
                </div>
                @error('rating')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Comment -->
            <div class="mb-6">
                <label for="komentar" class="block text-lg font-semibold text-gray-800 mb-3">
                    Ulasan Anda <span class="text-red-500">*</span>
                </label>
                <textarea name="komentar" id="komentar" rows="6"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition duration-300"
                    placeholder="Bagikan pengalaman Anda dengan produk ini... Apa yang Anda sukai? Apakah sesuai dengan ekspektasi?"
                    required>{{ old('komentar') }}</textarea>
                @error('komentar')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 pt-4">
                <a href="{{ route('riwayat-pembayaran') }}" 
                   class="flex-1 bg-gray-100 text-gray-700 px-6 py-3 rounded-xl hover:bg-gray-200 transition duration-300 text-center font-semibold">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <button type="submit"
                        class="flex-1 bg-gradient-to-r from-flowries-pink to-flowries-purple text-white px-6 py-3 rounded-xl hover:shadow-lg transition duration-300 font-semibold">
                    <i class="fas fa-paper-plane mr-2"></i>Kirim Ulasan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let currentRating = 0;

function setRating(rating) {
    currentRating = rating;
    document.getElementById('selected-rating').value = rating;
    
    // Update stars display
    const stars = document.querySelectorAll('.rating-star');
    stars.forEach((star, index) => {
        if (index < rating) {
            star.style.filter = 'grayscale(0)';
            star.style.opacity = '1';
            star.style.transform = 'scale(1.1)';
        } else {
            star.style.filter = 'grayscale(1)';
            star.style.opacity = '0.7';
            star.style.transform = 'scale(1)';
        }
    });
    
    // Update rating text
    const ratingTexts = [
        'Pilih rating dari 1-5 bintang',
        'Sangat Buruk',
        'Buruk',
        'Cukup',
        'Baik',
        'Sangat Baik'
    ];
    document.getElementById('rating-text').textContent = ratingTexts[rating];
}

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const rating = document.getElementById('selected-rating').value;
    const comment = document.getElementById('komentar').value.trim();
    
    if (!rating) {
        e.preventDefault();
        alert('Silakan berikan rating terlebih dahulu');
        return;
    }
    
    if (!comment) {
        e.preventDefault();
        alert('Silakan tulis ulasan Anda');
        return;
    }
});
</script>

<style>
.rating-star {
    filter: grayscale(1);
    opacity: 0.7;
    transition: all 0.3s ease;
    cursor: pointer;
    background: none;
    border: none;
}
</style>
@endsection