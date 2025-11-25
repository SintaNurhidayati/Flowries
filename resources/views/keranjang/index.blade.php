@extends('layouts.app')

@section('title', 'Keranjang Belanja - Flowries Bouquets')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8 pt-4">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-shopping-cart mr-3 text-flowries-pink"></i>Keranjang Belanja
        </h1>
        <div class="text-sm text-gray-600 bg-gray-100 px-4 py-2 rounded-full">
            {{ $keranjang_list->count() }} item di keranjang
        </div>
    </div>

    @if($keranjang_list->count() > 0)
    <!-- Main Checkout Form -->
    <form action="{{ route('checkout.cart') }}" method="POST" id="checkoutForm">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2 space-y-4">
                <!-- Select All -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" id="selectAll" class="w-5 h-5 text-flowries-pink border-gray-300 rounded focus:ring-flowries-pink">
                        <span class="text-lg font-semibold text-gray-800">Pilih Semua Item</span>
                    </label>
                </div>

                <!-- Cart Items List -->
                @foreach($keranjang_list as $item)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition duration-300">
                    <div class="flex items-center space-x-4">
                        <!-- Checkbox untuk checkout -->
                        <input type="checkbox" name="selected_items[]" value="{{ $item->id }}"
                            class="item-checkbox w-5 h-5 text-flowries-pink border-gray-300 rounded focus:ring-flowries-pink">

                        <!-- Product Image -->
                        <div class="w-20 h-20 bg-gradient-to-br from-pink-100 to-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-flower text-flowries-pink text-2xl"></i>
                        </div>

                        <!-- Product Info -->
                        <div class="flex-grow">
                            <h3 class="font-semibold text-gray-800 text-lg mb-1">{{ $item->produk->nama_buket }}</h3>
                            <p class="text-gray-600 text-sm mb-2">{{ $item->produk->kategori }}</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <span class="text-2xl font-bold text-flowries-pink">
                                        Rp {{ number_format($item->produk->harga, 0, ',', '.') }}
                                    </span>
                                    <span class="text-sm text-gray-500">x {{ $item->quantity }}</span>
                                </div>
                                <span class="text-lg font-bold text-gray-800 item-subtotal">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center space-x-2">
                            <!-- Edit Quantity -->
                            <a href="{{ route('keranjang.edit', $item->id) }}"
                                class="w-10 h-10 bg-blue-500 text-white rounded-lg flex items-center justify-center hover:bg-blue-600 transition duration-300"
                                title="Edit Quantity">
                                <i class="fas fa-edit text-sm"></i>
                            </a>

                            <!-- Delete -->
                            <form action="{{ route('keranjang.destroy', $item->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-10 h-10 bg-red-500 text-white rounded-lg flex items-center justify-center hover:bg-red-600 transition duration-300"
                                    title="Hapus dari Keranjang"
                                    onclick="return confirm('Hapus {{ $item->produk->nama_buket }} dari keranjang?')">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach

                <!-- ... kode sebelumnya ... -->

                <!-- Clear Cart - PASTIKAN FORM TERPISAH dan METHOD DELETE -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 text-center">
                    <form action="{{ route('keranjang.clear') }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="text-red-500 hover:text-red-700 font-medium transition duration-300"
                            onclick="return confirm('Yakin ingin mengosongkan seluruh keranjang?')">
                            <i class="fas fa-trash mr-2"></i>Kosongkan Keranjang
                        </button>
                    </form>
                </div>

                <!-- ... kode setelahnya ... -->

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-4">
                        <h3 class="text-xl font-bold text-gray-800 mb-4">Ringkasan Pesanan</h3>

                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Item:</span>
                                <span id="totalItems" class="font-semibold">0 item</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal:</span>
                                <span id="subtotal" class="font-semibold">Rp 0</span>
                            </div>
                            <div class="border-t border-gray-300 pt-3">
                                <div class="flex justify-between text-lg font-bold">
                                    <span>Total:</span>
                                    <span id="totalAmount" class="text-flowries-pink">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <!-- Checkout Button -->
                        <button type="submit"
                            id="checkoutBtn"
                            class="w-full bg-gradient-to-r from-flowries-pink to-flowries-purple text-white py-4 px-6 rounded-xl hover:shadow-lg transition duration-300 font-semibold text-lg disabled:opacity-50 disabled:cursor-not-allowed"
                            disabled>
                            <i class="fas fa-credit-card mr-3"></i>Checkout Selected Items
                        </button>

                        <!-- Continue Shopping -->
                        <a href="{{ route('produk.index') }}"
                            class="w-full bg-gray-100 text-gray-700 py-3 px-6 rounded-xl hover:bg-gray-200 transition duration-300 font-medium text-lg text-center block mt-4">
                            <i class="fas fa-shopping-bag mr-3"></i>Lanjutkan Belanja
                        </a>
                    </div>
                </div>
            </div>
    </form>
    @else
    <!-- Empty Cart -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
        <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-2xl text-gray-500 font-medium mb-4">Keranjang Anda Kosong</h3>
        <p class="text-gray-400 mb-8">Yuk, temukan produk menarik dan isi keranjang belanja Anda!</p>
        <a href="{{ route('produk.index') }}"
            class="bg-gradient-to-r from-flowries-pink to-flowries-purple text-white px-8 py-3 rounded-xl hover:shadow-lg transition duration-300 font-semibold text-lg">
            <i class="fas fa-store mr-3"></i>Jelajahi Produk
        </a>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('selectAll');
    const itemCheckboxes = document.querySelectorAll('.item-checkbox');
    const checkoutBtn = document.getElementById('checkoutBtn');
    const totalItems = document.getElementById('totalItems');
    const subtotal = document.getElementById('subtotal');
    const totalAmount = document.getElementById('totalAmount');

    // Mencegah form delete mempengaruhi form checkout
    document.querySelectorAll('form[action*="keranjang"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.stopPropagation(); // Hentikan event bubbling
        });
    });

    // Select All functionality
    selectAll.addEventListener('change', function() {
        itemCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSummary();
    });

    // Individual checkbox change
    itemCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSummary();
            selectAll.checked = Array.from(itemCheckboxes).every(cb => cb.checked);
        });
    });

    // Update summary
    function updateSummary() {
        const selectedItems = Array.from(itemCheckboxes).filter(cb => cb.checked);
        const totalSelected = selectedItems.length;
        
        let totalSubtotal = 0;
        selectedItems.forEach(checkbox => {
            const itemElement = checkbox.closest('.bg-white');
            const subtotalText = itemElement.querySelector('.item-subtotal').textContent;
            const subtotalValue = parseInt(subtotalText.replace(/[^\d]/g, ''));
            totalSubtotal += subtotalValue;
        });

        totalItems.textContent = `${totalSelected} item`;
        subtotal.textContent = `Rp ${totalSubtotal.toLocaleString('id-ID')}`;
        totalAmount.textContent = `Rp ${totalSubtotal.toLocaleString('id-ID')}`;
        checkoutBtn.disabled = totalSelected === 0;
    }

    // Form submission validation
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        const selectedItems = Array.from(itemCheckboxes).filter(cb => cb.checked);
        if (selectedItems.length === 0) {
            e.preventDefault();
            alert('Pilih minimal 1 item untuk checkout!');
        }
    });

    updateSummary();
});
</script>
@endsection