<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Pesanan - Warung Sembako</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <button id="sidebar-toggle" class="lg:hidden p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h1 class="text-2xl font-bold text-green-600 ml-2 lg:ml-0">
                        <i class="fas fa-store mr-2"></i>Warung Sembako
                    </h1>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <a href="{{ route('cart.show') }}" class="p-2 text-gray-600 hover:text-gray-900 relative">
                            <i class="fas fa-shopping-cart text-xl"></i>
                            <span id="cart-count" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">{{ $cartCount }}</span>
                        </a>
                    </div>
                    <div class="hidden md:block">
                        <span class="text-gray-700">Selamat berbelanja!</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="flex">
        <!-- Sidebar -->
        <div id="sidebar" class="w-64 bg-white shadow-lg transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out fixed lg:static inset-y-0 left-0 z-50">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Menu</h2>
                <nav class="space-y-2">
                    <a href="{{ route('user.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-md transition-colors">
                        <i class="fas fa-home mr-2"></i>Beranda
                    </a>
                    <a href="{{ route('user.products') }}" class="block px-4 py-2 text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-md transition-colors">
                        <i class="fas fa-box mr-2"></i>Produk
                    </a>
                    <a href="{{ route('cart.show') }}" class="block px-4 py-2 text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-md transition-colors">
                        <i class="fas fa-shopping-cart mr-2"></i>Keranjang
                    </a>
                    <a href="{{ route('order.status') }}" class="block px-4 py-2 text-white bg-green-600 rounded-md">
                        <i class="fas fa-clipboard-list mr-2"></i>Pesanan Saya
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <main class="flex-1 lg:ml-0">
            <div class="py-6">
                <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="text-center mb-8">
                <i class="fas fa-receipt text-6xl text-green-600 mb-4"></i>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Cek Status Pesanan Anda</h2>
                <p class="text-gray-600">Masukkan kode pesanan dan nomor HP untuk melihat status pesanan</p>
            </div>

            @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-md">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                @if(str_contains(session('success'), 'Kode pesanan'))
                <div class="mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded-md">
                    <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>
                    <strong>Catatan:</strong> Simpan nomor pesanan Anda untuk mengecek status pesanan di kemudian hari.
                </div>
                @endif
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-md">
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            </div>
            @endif

            <form action="{{ route('order.check') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="order_id" class="block text-sm font-medium text-gray-700 mb-2">Kode Pesanan</label>
                    <input type="number" id="order_id" name="order_id" required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                           placeholder="Masukkan kode pesanan"
                           value="{{ $lastOrderId ?? '' }}">
                    @if(isset($lastOrderId))
                    <p class="text-xs text-green-600 mt-1">
                        <i class="fas fa-info-circle mr-1"></i>
                        Nomor pesanan terakhir Anda: <strong>{{ $lastOrderId }}</strong>
                    </p>
                    @endif
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor HP</label>
                    <input type="tel" id="phone" name="phone" required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                           placeholder="Masukkan nomor HP yang digunakan saat pesan"
                           value="{{ $lastPhone ?? '' }}">
                    @if(isset($lastPhone))
                    <p class="text-xs text-green-600 mt-1">
                        <i class="fas fa-info-circle mr-1"></i>
                        Nomor HP terakhir yang digunakan: <strong>{{ $lastPhone }}</strong>
                    </p>
                    @endif
                </div>

                <button type="submit" 
                        class="w-full bg-green-600 text-white py-3 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors">
                    <i class="fas fa-search mr-2"></i>Cek Status Pesanan
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Penting</h3>
                <div class="space-y-3 text-sm text-gray-600">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                        <div>
                            <p class="font-medium">Kode pesanan akan diberikan setelah Anda melakukan checkout</p>
                            <p class="text-xs text-gray-500 mt-1">Nomor pesanan akan muncul di halaman ini setelah proses checkout selesai</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-phone text-blue-500 mt-1 mr-3"></i>
                        <p>Nomor HP harus sama dengan yang digunakan saat memesan</p>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-clock text-blue-500 mt-1 mr-3"></i>
                        <p>Status pesanan akan diperbarui oleh admin</p>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-question-circle text-orange-500 mt-1 mr-3"></i>
                        <div>
                            <p class="font-medium">Tidak ada nomor pesanan?</p>
                            <p class="text-xs text-gray-500 mt-1">Pastikan Anda sudah menyelesaikan proses checkout. Jika masih bermasalah, hubungi admin.</p>
                        </div>
                    </div>
                </div>
            </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Overlay for mobile sidebar -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

    <script>
        // Sidebar toggle
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            sidebarOverlay.classList.toggle('hidden');
        });

        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
        });
    </script>
</body>
</html>
