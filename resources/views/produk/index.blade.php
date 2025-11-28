<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<script src="https://cdn.tailwindcss.com"></script>
<title>Kelola Produk - Flowries</title>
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
    <div class="flex justify-between mb-6">
      <h2 class="text-2xl font-bold text-pink-700">Kelola Produk</h2>
      <a href="{{ route('produk.create') }}" class="bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700">Tambah Produk</a>
    </div>

    <table class="min-w-full bg-white rounded-xl shadow-lg overflow-hidden">
      <thead class="bg-pink-200 text-pink-800">
        <tr>
          <th class="py-3 px-4 text-left">No</th>
          <th class="py-3 px-4 text-left">Gambar</th>
          <th class="py-3 px-4 text-left">Nama Produk</th>
          <th class="py-3 px-4 text-left">Harga</th>
          <th class="py-3 px-4 text-left">Stok</th>
          <th class="py-3 px-4 text-left">Kategori</th>
          <th class="py-3 px-4 text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($produk as $index => $p)
        <tr class="border-b hover:bg-pink-50">
          <td class="py-3 px-4">{{ $index + 1 }}</td>
          <td class="py-3 px-4">
            @if($p->gambar)
              <img src="/storage/{{ $p->gambar }}" alt="{{ $p->nama_produk }}" class="h-16 w-16 object-cover rounded-lg">
            @else
              <div class="h-16 w-16 bg-gray-200 rounded-lg flex items-center justify-center text-xs text-gray-500">Tidak ada gambar</div>
            @endif
          </td>
          <td class="py-3 px-4">{{ $p->nama_produk }}</td>
          <td class="py-3 px-4">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
          <td class="py-3 px-4">{{ $p->stok }}</td>
          <td class="py-3 px-4 capitalize">{{ $p->kategori }}</td>
          <td class="py-3 px-4 text-center">
            <div class="flex gap-2 justify-center">
              <a href="{{ route('produk.edit', $p->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg text-sm">Edit</a>
              <form action="{{ route('produk.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin hapus produk ini?')" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="bg-pink-600 hover:bg-pink-700 text-white px-3 py-1 rounded-lg text-sm">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
