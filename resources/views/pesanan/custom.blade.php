<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<script src="https://cdn.tailwindcss.com"></script>
<title>Pesanan Custom - Flowries</title>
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
    <h2 class="text-2xl font-bold text-pink-700 mb-6">Kelola Pesanan Custom</h2>

    <table class="min-w-full bg-white rounded-xl shadow-lg overflow-hidden">
      <thead class="bg-pink-200 text-pink-800">
        <tr>
          <th class="py-3 px-4">No</th>
          <th class="py-3 px-4">Nama Pelanggan</th>
          <th class="py-3 px-4">Bunga</th>
          <th class="py-3 px-4">Ukuran</th>
          <th class="py-3 px-4">Harga</th>
          <th class="py-3 px-4">Status</th>
          <th class="py-3 px-4">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($pesanan as $index => $p)
        <tr class="border-b hover:bg-pink-50 text-center">
          <td>{{ $index + 1 }}</td>
          <td>{{ $p->nama_pelanggan }}</td>
          <td>{{ $p->bunga }}</td>
          <td>{{ $p->ukuran_buket }}</td>
          <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
          <td>
            <form method="POST" action="{{ route('pesanan.updateStatus', $p->id) }}">
              @csrf
              <input type="hidden" name="type" value="custom">
              <select name="status" class="border rounded-lg px-2 py-1 bg-pink-50">
                <option {{ $p->status == 'Pesanan Diterima' ? 'selected':'' }}>Pesanan Diterima</option>
                <option {{ $p->status == 'Pesanan Diproses' ? 'selected':'' }}>Pesanan Diproses</option>
                <option {{ $p->status == 'Pesanan Selesai' ? 'selected':'' }}>Pesanan Selesai</option>
              </select>
              <button class="ml-2 bg-pink-600 text-white px-2 py-1 rounded hover:bg-pink-700 text-sm">✔</button>
            </form>
          </td>
          <td><img src="/images/{{ $p->bukti_pembayaran }}" width="60" class="mx-auto"></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
