<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Flowries Bouquets</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'flowries-pink': '#ec4899',
                        'flowries-purple': '#a855f7',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-pink-50 to-purple-50 min-h-screen">
    <!-- Header -->
    <nav class="bg-white shadow-lg border-b border-pink-100">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-flowries-pink to-flowries-purple rounded-full flex items-center justify-center">
                        <i class="fas fa-flower text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Flowries Bouquets</h1>
                        <p class="text-xs text-gray-500">Beautiful Flowers for Special Moments</p>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-flowries-pink transition duration-300 font-medium">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                    <a href="{{ route('produk.index') }}" class="text-gray-700 hover:text-flowries-pink transition duration-300 font-medium">
                        <i class="fas fa-store mr-2"></i>Produk
                    </a>
                    
                    @if(session('user_id'))
                        <a href="{{ route('keranjang.index') }}" class="text-gray-700 hover:text-flowries-pink transition duration-300 font-medium relative">
                            <i class="fas fa-shopping-cart mr-2"></i>Keranjang
                        </a>
                        <a href="{{ route('riwayat.pembayaran') }}" class="text-gray-700 hover:text-flowries-pink transition duration-300 font-medium">
                            <i class="fas fa-history mr-2"></i>Riwayat
                        </a>
                        <div class="flex items-center space-x-3">
                            <span class="text-sm text-gray-600 bg-pink-50 px-3 py-1 rounded-full">
                                <i class="fas fa-user mr-1"></i>{{ session('user_name') }}
                            </span>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-gray-600 hover:text-red-500 transition duration-300">
                                    <i class="fas fa-sign-out-alt"></i>
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="bg-gradient-to-r from-flowries-pink to-flowries-purple text-white px-6 py-2 rounded-full hover:shadow-lg transition duration-300 font-medium">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-6 shadow-sm flex items-center">
                <i class="fas fa-check-circle text-green-500 mr-3 text-lg"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-xl mb-6 shadow-sm flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 mr-3 text-lg"></i>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        @endif

        @if(session('info'))
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-6 py-4 rounded-xl mb-6 shadow-sm flex items-center">
                <i class="fas fa-info-circle text-blue-500 mr-3 text-lg"></i>
                <span class="font-medium">{{ session('info') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-800 to-gray-900 text-white mt-16">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-flowries-pink to-flowries-purple rounded-full flex items-center justify-center">
                            <i class="fas fa-flower text-white text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold">Flowries Bouquets</h3>
                    </div>
                    <p class="text-gray-300 mb-4 leading-relaxed">
                        Menghadirkan keindahan bunga terbaik untuk setiap momen spesial dalam hidup Anda. 
                        Dengan kualitas premium dan pelayanan terbaik.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-flowries-pink transition duration-300">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-flowries-pink transition duration-300">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-flowries-pink transition duration-300">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition duration-300">Home</a></li>
                        <li><a href="{{ route('produk.index') }}" class="text-gray-300 hover:text-white transition duration-300">Katalog Produk</a></li>
                        @if(session('user_id'))
                            <li><a href="{{ route('keranjang.index') }}" class="text-gray-300 hover:text-white transition duration-300">Keranjang</a></li>
                            <li><a href="{{ route('riwayat.pembayaran') }}" class="text-gray-300 hover:text-white transition duration-300">Riwayat</a></li>
                        @endif
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak Kami</h4>
                    <div class="space-y-3 text-gray-300">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-phone text-flowries-pink"></i>
                            <span>+62 812-3456-7890</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-flowries-pink"></i>
                            <span>hello@flowries.com</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-map-marker-alt text-flowries-pink"></i>
                            <span>Jakarta, Indonesia</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 Flowries Bouquets. All rights reserved. Made with <i class="fas fa-heart text-flowries-pink mx-1"></i> for beautiful moments.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Rating stars interaction
        document.addEventListener('DOMContentLoaded', function() {
            const ratingStars = document.querySelectorAll('.rating-star');
            
            ratingStars.forEach(star => {
                star.addEventListener('click', function() {
                    const rating = this.dataset.rating;
                    const container = this.closest('.rating-container');
                    
                    // Update stars display
                    container.querySelectorAll('.rating-star').forEach(s => {
                        const starRating = s.dataset.rating;
                        if (starRating <= rating) {
                            s.classList.remove('text-gray-300');
                            s.classList.add('text-yellow-400');
                        } else {
                            s.classList.remove('text-yellow-400');
                            s.classList.add('text-gray-300');
                        }
                    });
                    
                    // Set hidden input value
                    const ratingInput = container.querySelector('input[name="rating"]');
                    if (ratingInput) {
                        ratingInput.value = rating;
                    }
                });
            });
        });
    </script>
</body>
</html>