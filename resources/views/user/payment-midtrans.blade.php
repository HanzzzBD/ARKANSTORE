<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Midtrans - Warung Sembako</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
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
                    <!-- Page Header -->
                    <div class="mb-8">
                        <h2 class="text-3xl font-bold text-gray-900">Pembayaran Midtrans</h2>
                        <p class="mt-2 text-gray-600">Pesanan #{{ $order->order_id }} - {{ $order->customer_name }}</p>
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

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Payment Section -->
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-4">Pembayaran</h3>

                            <div class="mb-6">
                                <div class="bg-blue-50 p-4 rounded-lg mb-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-credit-card text-blue-600 text-2xl mr-3"></i>
                                        <div>
                                            <h4 class="text-lg font-semibold text-gray-900">Midtrans Payment Gateway</h4>
                                            <p class="text-sm text-gray-600">Pilih metode pembayaran yang tersedia</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Midtrans Snap Button -->
                                <div class="text-center">
                                    <button id="pay-button" class="w-full bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 transition-colors text-lg font-semibold">
                                        <i class="fas fa-credit-card mr-2"></i>Bayar Sekarang
                                    </button>
                                    <button id="change-method-button" class="mt-3 w-full bg-gray-100 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-200 transition-colors text-sm font-medium">
                                        <i class="fas fa-exchange-alt mr-2"></i>Ganti Metode Pembayaran
                                    </button>
                                    <p class="text-sm text-gray-500 mt-2">Klik tombol di atas untuk memilih metode pembayaran</p>
                                </div>
                            </div>

                            <!-- Payment Instructions -->
                            <div class="mb-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Metode Pembayaran Tersedia:</h4>
                                <div class="grid grid-cols-2 gap-2 text-sm">
                                    <div class="flex items-center">
                                        <i class="fas fa-credit-card text-blue-500 mr-2"></i>
                                        <span>Kartu Kredit/Debit</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-university text-green-500 mr-2"></i>
                                        <span>Virtual Account</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-mobile-alt text-purple-500 mr-2"></i>
                                        <span>E-Wallet</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-qrcode text-orange-500 mr-2"></i>
                                        <span>QRIS</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-store text-red-500 mr-2"></i>
                                        <span>Convenience Store</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-credit-card text-indigo-500 mr-2"></i>
                                        <span>Installment</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Order Summary -->
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h3>

                            <div class="space-y-4">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">ID Pesanan:</span>
                                    <span class="font-medium">#{{ $order->order_id }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Nama:</span>
                                    <span class="font-medium">{{ $order->customer_name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Nomor HP:</span>
                                    <span class="font-medium">{{ $order->phone }}</span>
                                </div>
                                @if($order->customer_email)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Email:</span>
                                    <span class="font-medium">{{ $order->customer_email }}</span>
                                </div>
                                @endif
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Metode Pembayaran:</span>
                                    <span class="font-medium">Midtrans</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Status Pembayaran:</span>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $order->payment_status === 'paid' ? 'Sudah Dibayar' : 'Belum Dibayar' }}
                                    </span>
                                </div>
                            </div>

                            <div class="border-t pt-4 mt-4">
                                <div class="flex justify-between text-lg font-semibold">
                                    <span>Total:</span>
                                    <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div class="mt-6 p-4 bg-yellow-50 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-info-circle text-yellow-500 mr-2"></i>
                                    <span class="text-yellow-700 text-sm">Pembayaran akan otomatis terkonfirmasi setelah berhasil</span>
                                </div>
                            </div>

                            <div class="mt-4 text-center">
                                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                                    <a href="{{ route('order.status') }}" class="text-sm text-green-600 hover:text-green-500">
                                        <i class="fas fa-arrow-left mr-1"></i>Kembali ke Status Pesanan
                                    </a>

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

        // Midtrans Snap integration
        function openSnap() {
            snap.pay('{{ $snapToken }}', {
                // Optional
                onSuccess: function(result) {
                    console.log('Payment success:', result);
                    // Redirect to finish page
                    window.location.href = '{{ route("payment.finish", $order->id) }}';
                },
                // Optional
                onPending: function(result) {
                    console.log('Payment pending:', result);
                    // Stay on page and show instructions instead of redirecting
                    const pendingNoticeId = 'midtrans-pending-notice';
                    if (!document.getElementById(pendingNoticeId)) {
                        const notice = document.createElement('div');
                        notice.id = pendingNoticeId;
                        notice.className = 'mt-4 p-3 bg-blue-100 border border-blue-300 text-blue-800 rounded';
                        notice.innerHTML = '<i class="fas fa-info-circle mr-2"></i>Pembayaran sedang menunggu. Ikuti instruksi yang tampil di popup/email/halaman pembayaran Anda.';
                        const container = document.querySelector('.bg-white.rounded-lg.shadow-md.p-6');
                        if (container) container.prepend(notice);
                    }
                },
                // Optional
                onError: function(result) {
                    console.log('Payment error:', result);
                    // Stay on page and show error instead of redirecting
                    const errorNoticeId = 'midtrans-error-notice';
                    if (!document.getElementById(errorNoticeId)) {
                        const notice = document.createElement('div');
                        notice.id = errorNoticeId;
                        notice.className = 'mt-4 p-3 bg-red-100 border border-red-300 text-red-800 rounded';
                        notice.innerHTML = '<i class="fas fa-exclamation-circle mr-2"></i>Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.';
                        const container = document.querySelector('.bg-white.rounded-lg.shadow-md.p-6');
                        if (container) container.prepend(notice);
                    }
                },
                // Handle when user closes the Snap popup without completing payment
                onClose: function() {
                    // Stay on the same page and show a gentle notice
                    const notice = document.createElement('div');
                    notice.className = 'mt-4 p-3 bg-yellow-100 border border-yellow-300 text-yellow-800 rounded';
                    notice.innerHTML = '<i class="fas fa-info-circle mr-2"></i>Pembayaran dibatalkan. Anda masih bisa melanjutkan dengan menekan tombol "Bayar Sekarang".';
                    const container = document.querySelector('.bg-white.rounded-lg.shadow-md.p-6');
                    if (container && !document.getElementById('midtrans-close-notice')) {
                        notice.id = 'midtrans-close-notice';
                        container.prepend(notice);
                    }
                }
            });
        }

        document.getElementById('pay-button').onclick = openSnap;
        document.getElementById('change-method-button').onclick = openSnap;

        // Note: Auto-open removed to prevent popup blocking issues
        // Users will click the pay button manually for better UX
    </script>
</body>
</html>
