<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<script src="https://cdn.tailwindcss.com"></script>
<title>Tambah Produk - Flowries</title>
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
      <h2 class="text-2xl font-bold text-pink-700 mb-6 text-center">Tambah Produk Baru</h2>

      <form method="POST" action="{{ route('produk.store') }}" enctype="multipart/form-data">
        @csrf

        <!-- Nama Produk -->
        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Nama Produk</label>
          <input type="text" name="nama_produk" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
        </div>

        <!-- Deskripsi -->
        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Deskripsi</label>
          <textarea name="deskripsi" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none"></textarea>
        </div>

        <!-- Harga -->
        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Harga (Rp)</label>
          <input type="number" name="harga" required min="0" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
        </div>

        <!-- Stok -->
        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Stok</label>
          <input type="number" name="stok" required min="1" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
        </div>

        <!-- Kategori -->
        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Kategori</label>
          <select name="kategori" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
            <option value="buket">Buket</option>
            <option value="bloom box">Bloom Box</option>
            <option value="vase">Vase</option>
          </select>
        </div>

        <!-- Gambar -->
        <div class="mb-6">
          <label class="block text-gray-700 mb-1">Gambar Produk</label>
          <input type="file" name="gambar" accept="image/*" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
          <p class="text-gray-500 text-sm mt-1">Format: JPG, PNG, atau GIF (Max: 2MB)</p>
        </div>

        <!-- Tombol -->
        <div class="flex justify-between">
          <a href="{{ route('produk.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg">Batal</a>
          <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-2 rounded-lg">Simpan Produk</button>
        </div>

      </form>
    </div>
  </div>
</div>

</body>
</html>
