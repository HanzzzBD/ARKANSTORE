<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Warung Sembako</title>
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
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="bg-white rounded-lg shadow-md p-8">
                        <div class="text-center mb-8">
                            <i class="fas fa-credit-card text-6xl text-green-600 mb-4"></i>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Pembayaran Pesanan #{{ $order->id }}</h2>
                            <p class="text-gray-600">Silakan lakukan pembayaran sesuai metode yang dipilih</p>
                        </div>

                        @if(session('success'))
                        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-md">
                            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                        </div>
                        @endif

                        @if(session('error'))
                        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-md">
                            <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                        </div>
                        @endif

                        <!-- Order Summary -->
                        <div class="bg-gray-50 rounded-lg p-6 mb-8">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-2">Informasi Pelanggan</h4>
                                    <p class="text-sm text-gray-600"><strong>Nama:</strong> {{ $order->customer_name }}</p>
                                    <p class="text-sm text-gray-600"><strong>HP:</strong> {{ $order->phone }}</p>
                                    @if($order->customer_email)
                                    <p class="text-sm text-gray-600"><strong>Email:</strong> {{ $order->customer_email }}</p>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-2">Detail Pesanan</h4>
                                    <p class="text-sm text-gray-600"><strong>Total:</strong> Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                                    <p class="text-sm text-gray-600"><strong>Metode:</strong> {{ $order->payment_method }}</p>
                                    <p class="text-sm text-gray-600"><strong>Status:</strong> 
                                        <span class="px-2 py-1 text-xs rounded-full 
                                            @if($order->payment_status === 'paid') bg-green-100 text-green-800
                                            @else bg-yellow-100 text-yellow-800 @endif">
                                            {{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum Dibayar' }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Instructions -->
                        @if($order->payment_method === 'COD')
                        <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-8">
                            <h3 class="text-lg font-semibold text-green-900 mb-4">
                                <i class="fas fa-info-circle mr-2"></i>Instruksi Pembayaran COD
                            </h3>
                            <div class="space-y-3">
                                <p class="text-green-800">Pembayaran dilakukan saat mengambil barang di lokasi warung.</p>
                                <div class="bg-white p-4 rounded border">
                                    <p class="font-semibold text-gray-900">Total yang harus dibayar:</p>
                                    <p class="text-2xl font-bold text-green-600">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                                </div>
                                <div class="bg-yellow-50 p-3 rounded border border-yellow-200">
                                    <p class="text-sm text-yellow-800">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                        <strong>Catatan:</strong> Pastikan membawa uang pas untuk pembayaran COD.
                                    </p>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="bg-red-50 border border-red-200 rounded-lg p-6 mb-8">
                            <h3 class="text-lg font-semibold text-red-900 mb-4">
                                <i class="fas fa-exclamation-triangle mr-2"></i>Metode Pembayaran Tidak Valid
                            </h3>
                            <p class="text-red-800 mb-4">Metode pembayaran ini tidak didukung di halaman ini.</p>
                            <div class="bg-white p-4 rounded border">
                                <p class="text-sm text-gray-700 mb-2"><strong>Metode pembayaran pesanan:</strong> {{ $order->payment_method }}</p>
                                <p class="text-sm text-gray-700 mb-2"><strong>Status:</strong> {{ $order->payment_status }}</p>
                                @if($order->payment_method === 'MIDTRANS')
                                <p class="text-sm text-blue-700">Pesanan Midtrans seharusnya diarahkan ke halaman pembayaran Midtrans.</p>
                                @endif
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('order.status') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Status Pesanan
                                </a>
                            </div>
                        </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="{{ route('order.status') }}" 
                               class="flex-1 bg-green-600 text-white py-3 px-6 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors text-center">
                                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Status Pesanan
                            </a>
                        </div>

                        <!-- Important Notes -->
                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Catatan Penting</h3>
                            <div class="space-y-3 text-sm text-gray-600">
                                <div class="flex items-start">
                                    <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                                    <p>Pastikan nominal transfer sesuai dengan total pesanan</p>
                                </div>
                                <div class="flex items-start">
                                    <i class="fas fa-clock text-orange-500 mt-1 mr-3"></i>
                                    <p>Pesanan akan diproses setelah pembayaran dikonfirmasi</p>
                                </div>
                                <div class="flex items-start">
                                    <i class="fas fa-phone text-green-500 mt-1 mr-3"></i>
                                    <p>Hubungi admin jika ada pertanyaan: 089637037236</p>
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
