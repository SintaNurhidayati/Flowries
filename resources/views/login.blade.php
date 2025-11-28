<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<script src="https://cdn.tailwindcss.com"></script>
<title>Login Admin Produk - Flowries</title>
</head>
<body class="bg-pink-100 min-h-screen flex items-center justify-center font-[New_Century_Schoolbook,_TeX_Gyre_Schola,_serif]">

<form method="POST" action="{{ route('login.post') }}" class="bg-white shadow-xl rounded-2xl p-8 w-96">
    @csrf
    <h2 class="text-2xl text-center font-bold text-pink-700 mb-6">Login Admin Produk</h2>

    <label class="block text-gray-700 mb-1">Username</label>
    <input name="username" class="w-full border border-gray-300 rounded-lg px-4 py-2 mb-4 focus:ring-2 focus:ring-pink-400">

    <label class="block text-gray-700 mb-1">Password</label>
    <input type="password" name="password" class="w-full border border-gray-300 rounded-lg px-4 py-2 mb-6 focus:ring-2 focus:ring-pink-400">

    <button class="w-full bg-pink-600 hover:bg-pink-700 text-white py-2 rounded-lg">Masuk</button>

    @error('username')
        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
    @enderror
</form>

</body>
</html>
