<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<script src="https://cdn.tailwindcss.com"></script>
<title>Dashboard Admin Produk - Flowries</title>
</head>
<body class="bg-pink-50 font-[New_Century_Schoolbook,_TeX_Gyre_Schola,_serif]">

<nav class="bg-pink-200 p-4 flex justify-between shadow-md">
  <h1 class="text-xl font-bold text-pink-700">Flowries Admin Produk</h1>
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-lg">Logout</button>
  </form>
</nav>

<div class="flex min-h-screen">
  @include('sidebar')

  <div class="flex-1 p-8">
    <h2 class="text-2xl font-bold text-pink-700 mb-6">Dashboard</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="bg-white shadow-lg p-6 rounded-2xl text-center">
        <p class="text-gray-600">Total Produk</p>
        <p class="text-3xl font-bold text-pink-600">{{ $produkCount }}</p>
      </div>
      <div class="bg-white shadow-lg p-6 rounded-2xl text-center">
        <p class="text-gray-600">Pesanan Katalog</p>
        <p class="text-3xl font-bold text-pink-600">{{ $katalogCount }}</p>
      </div>
      <div class="bg-white shadow-lg p-6 rounded-2xl text-center">
        <p class="text-gray-600">Pesanan Custom</p>
        <p class="text-3xl font-bold text-pink-600">{{ $customCount }}</p>
      </div>
    </div>
  </div>
</div>

</body>
</html>
