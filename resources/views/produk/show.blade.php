@extends('layouts.app')

@section('title', $produk->nama_buket . ' - Flowries Bouquets')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Product Details -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-6 lg:p-8">
            <!-- Product Image -->
            <div class="flex justify-center">
                <div class="w-full max-w-md h-96 bg-gradient-to-br from-pink-100 to-purple-100 rounded-2xl flex items-center justify-center relative overflow-hidden">
                    <i class="fas fa-flower text-flowries-pink text-8xl"></i>
                    <div class="absolute top-4 right-4">
                        <span class="bg-white/90 backdrop-blur-sm text-flowries-pink text-sm px-3 py-1 rounded-full font-medium shadow-sm">
                            {{ $produk->kategori }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="space-y-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-3">{{ $produk->nama_buket }}</h1>
                    
                    <!-- Rating -->
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="flex text-yellow-400 text-lg">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star{{ $i <= ($rating_avg ?? 0) ? '' : '-o' }}"></i>
                            @endfor
                        </div>
                        <span class="text-gray-600">({{ number_format($rating_avg ?? 0, 1) }}) • {{ $total_ulasan ?? 0 }} ulasan</span>
                    </div>
                </div>

                <div>
                    <span class="text-4xl font-bold text-flowries-pink">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                    <p class="text-green-600 mt-2 flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>Stok: {{ $produk->stok }} tersedia
                    </p>
                </div>

                <div class="prose max-w-none">
                    <p class="text-gray-700 leading-relaxed text-lg">{{ $produk->deskripsi }}</p>
                </div>

                <!-- Action Buttons -->
                @if(session('user_id'))
                <div class="space-y-4">
                    <div class="flex items-center space-x-4">
                        <label class="text-gray-700 font-medium text-lg">Quantity:</label>
                        <div class="flex items-center space-x-2">
                            <input type="number" id="quantityInput" value="1" min="1" max="{{ $produk->stok }}" 
                                   class="w-20 px-3 py-2 border border-gray-300 rounded-xl text-center text-lg font-medium focus:ring-2 focus:ring-flowries-pink focus:border-transparent">
                        </div>
                        <div class="text-lg font-semibold text-gray-800">
                            Total: <span id="totalPrice" class="text-flowries-pink">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    
                    <div class="flex space-x-4">
                        <!-- Add to Cart Form -->
                        <form action="{{ route('keranjang.store', $produk->id) }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="quantity" id="cartQuantity" value="1">
                            <button type="submit" 
                                    class="w-full bg-gradient-to-r from-flowries-pink to-flowries-purple text-white py-4 px-6 rounded-xl hover:shadow-lg transition duration-300 font-semibold text-lg">
                                <i class="fas fa-shopping-cart mr-3"></i>Tambahkan ke Keranjang
                            </button>
                        </form>
                        
                        <!-- Direct Checkout Form -->
                        <form action="{{ route('checkout.direct') }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                            <input type="hidden" name="quantity" id="checkoutQuantity" value="1">
                            <button type="submit" 
                                    class="w-full bg-green-500 text-white py-4 px-6 rounded-xl hover:bg-green-600 transition duration-300 font-semibold text-lg">
                                <i class="fas fa-bolt mr-3"></i>Beli Sekarang
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-yellow-500 text-xl mr-3"></i>
                        <div>
                            <p class="text-yellow-800 font-medium">Silakan login untuk membeli produk</p>
                            <p class="text-yellow-700 text-sm mt-1">Login untuk menambahkan produk ke keranjang dan melakukan pembelian.</p>
                            <a href="{{ route('login') }}" class="inline-block mt-3 bg-yellow-500 text-white px-6 py-2 rounded-lg hover:bg-yellow-600 transition duration-300 font-medium">
                                <i class="fas fa-sign-in-alt mr-2"></i>Login Sekarang
                            </a>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="border-t border-gray-200 p-6 lg:p-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Ulasan Pelanggan</h2>
                <a href="{{ route('ulasan.produk', $produk->id) }}" class="text-flowries-pink hover:text-purple-600 font-medium flex items-center">
                    Lihat Semua Ulasan <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>

            @if(isset($ulasan_list) && $ulasan_list->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($ulasan_list as $ulasan)
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-flowries-pink to-flowries-purple rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800">{{ $ulasan->user->name ?? 'User' }}</h4>
                            <div class="flex text-yellow-400 text-sm">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star{{ $i <= ($ulasan->rating ?? 0) ? '' : '-o' }}"></i>
                                @endfor
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-700 mb-3">{{ $ulasan->komentar ?? '' }}</p>
                    <p class="text-sm text-gray-500">{{ $ulasan->created_at->format('d M Y') ?? '' }}</p>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-12">
                <i class="fas fa-comment-slash text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl text-gray-500 font-medium">Belum ada ulasan</h3>
                <p class="text-gray-400 mt-2">Jadilah yang pertama memberikan ulasan untuk produk ini.</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Related Products -->
    @if(isset($produk_terkait) && $produk_terkait->count() > 0)
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-8">Produk Lainnya</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($produk_terkait as $related)
            <a href="{{ route('produk.show', $related->id) }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition duration-300 group">
                <div class="h-48 bg-gradient-to-br from-pink-100 to-purple-100 flex items-center justify-center">
                    <i class="fas fa-flower text-flowries-pink text-4xl group-hover:scale-110 transition duration-300"></i>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-800 mb-2 group-hover:text-flowries-pink transition duration-300 line-clamp-1">{{ $related->nama_buket }}</h3>
                    <p class="text-flowries-pink font-bold text-lg">Rp {{ number_format($related->harga, 0, ',', '.') }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantityInput = document.getElementById('quantityInput');
    const cartQuantity = document.getElementById('cartQuantity');
    const checkoutQuantity = document.getElementById('checkoutQuantity');
    const totalPrice = document.getElementById('totalPrice');
    
    // Get base price from PHP variable
    const basePrice = {{ $produk->harga }};
    
    function updatePrices() {
        const quantity = parseInt(quantityInput.value) || 1;
        const total = basePrice * quantity;
        
        // Update hidden inputs
        if (cartQuantity) cartQuantity.value = quantity;
        if (checkoutQuantity) checkoutQuantity.value = quantity;
        
        // Update displayed total price
        if (totalPrice) {
            totalPrice.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
    }
    
    if (quantityInput) {
        quantityInput.addEventListener('change', function() {
            let value = parseInt(this.value) || 1;
            const maxStock = {{ $produk->stok }};
            if (value < 1) value = 1;
            if (value > maxStock) value = maxStock;
            this.value = value;
            updatePrices();
        });
        
        quantityInput.addEventListener('input', function() {
            updatePrices();
        });
    }

    // Initialize prices
    updatePrices();
});
</script>

<style>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection