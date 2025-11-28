<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<script src="https://cdn.tailwindcss.com"></script>
<title>Edit Produk - Flowries</title>
</head>
<body class="bg-pink-50 font-[New_Century_Schoolbook,_TeX_Gyre_Schola,_serif]">

<!-- Navbar -->
<nav class="bg-pink-200 p-4 flex justify-between shadow-md">
  <h1 class="text-xl font-bold text-pink-700">Flowries Admin Produk</h1>
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-lg">Logout</button>
  </form>
</nav>

<!-- Layout -->
<div class="flex min-h-screen">
  @include('sidebar')

  <!-- Konten utama -->
  <div class="flex-1 p-8">
    <div class="max-w-2xl mx-auto bg-white shadow-xl rounded-2xl p-8">
      <h2 class="text-2xl font-bold text-pink-700 mb-6 text-center">Edit Produk</h2>

      <form method="POST" action="{{ route('produk.update', $produk->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Nama Produk -->
        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Nama Produk</label>
          <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
        </div>

        <!-- Deskripsi -->
        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Deskripsi</label>
          <textarea name="deskripsi" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">{{ $produk->deskripsi }}</textarea>
        </div>

        <!-- Harga -->
        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Harga (Rp)</label>
          <input type="number" name="harga" value="{{ $produk->harga }}" required min="0" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
        </div>

        <!-- Stok -->
        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Stok</label>
          <input type="number" name="stok" value="{{ $produk->stok }}" required min="1" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
        </div>

        <!-- Kategori -->
        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Kategori</label>
          <select name="kategori" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
            <option value="buket" {{ $produk->kategori == 'buket' ? 'selected' : '' }}>Buket</option>
            <option value="bloom box" {{ $produk->kategori == 'bloom box' ? 'selected' : '' }}>Bloom Box</option>
            <option value="vase" {{ $produk->kategori == 'vase' ? 'selected' : '' }}>Vase</option>
          </select>
        </div>

        <!-- Gambar -->
        <div class="mb-6">
          <label class="block text-gray-700 mb-1">Gambar Produk</label>
          @if($produk->gambar)
            <div class="mb-3">
              <p class="text-gray-600 text-sm">Gambar saat ini:</p>
              <img src="/storage/{{ $produk->gambar }}" alt="{{ $produk->nama_produk }}" class="h-32 w-32 object-cover rounded-lg mt-2">
            </div>
          @endif
          <input type="file" name="gambar" accept="image/*" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
          <p class="text-gray-500 text-sm mt-1">Format: JPG, PNG, atau GIF (Max: 2MB) - Kosongkan jika tidak ingin mengubah gambar</p>
        </div>

        <!-- Tombol -->
        <div class="flex justify-between">
          <a href="{{ route('produk.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg">Batal</a>
          <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-2 rounded-lg">Simpan Perubahan</button>
        </div>

      </form>
    </div>
  </div>
</div>

</body>
</html>
