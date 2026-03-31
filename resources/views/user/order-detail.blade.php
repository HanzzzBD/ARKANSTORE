<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Warung Sembako</title>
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
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <!-- Order Header -->
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900">Pesanan #{{ $order->id }}</h2>
                        <p class="text-sm text-gray-500">Tanggal: {{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div class="text-right">
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'ready' => 'bg-blue-100 text-blue-800',
                                'completed' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800'
                            ];
                            $statusLabels = [
                                'pending' => 'Menunggu Konfirmasi',
                                'ready' => 'Siap Diambil',
                                'completed' => 'Sudah Diambil',
                                'cancelled' => 'Dibatalkan'
                            ];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$order->status] }}">
                            {{ $statusLabels[$order->status] }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900 mb-3">Informasi Pelanggan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Nama</p>
                        <p class="font-medium text-gray-900">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Nomor HP</p>
                        <p class="font-medium text-gray-900">{{ $order->phone }}</p>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Item Pesanan</h3>
                <div class="space-y-4">
                    @foreach($order->orderItems as $item)
                    <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                        <div class="flex-shrink-0">
                            @if($item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded-md">
                            @else
                                <div class="w-16 h-16 bg-gray-200 rounded-md flex items-center justify-center">
                                    <i class="fas fa-image text-xl text-gray-400"></i>
                                </div>
                            @endif
                        </div>
                        
                        <div class="flex-1 min-w-0">
                            <h4 class="text-lg font-medium text-gray-900">{{ $item->product->name }}</h4>
                            <p class="text-sm text-gray-500">{{ $item->product->category }}</p>
                        </div>
                        
                        <div class="text-right">
                            <p class="text-sm text-gray-500">Qty: {{ $item->quantity }}</p>
                            <p class="text-sm text-gray-500">@ Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                            <p class="font-semibold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary -->
            <div class="px-6 py-4">
                <div class="flex justify-between items-center text-lg font-semibold text-gray-900">
                    <span>Total Pesanan:</span>
                    <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
                
                <div class="mt-4 p-4 {{ $order->status === 'cancelled' ? 'bg-gray-50' : 'bg-blue-50' }} rounded-lg">
                    <div class="flex items-center">
                        @php
                            $paymentMethods = [
                                'COD' => ['icon' => 'fas fa-money-bill-wave', 'name' => 'Bayar di Tempat (COD)', 'desc' => 'Pembayaran saat mengambil barang'],
                                'DANA' => ['icon' => 'fas fa-mobile-alt', 'name' => 'DANA', 'desc' => 'Transfer via DANA'],
                                'QRIS' => ['icon' => 'fas fa-qrcode', 'name' => 'QRIS', 'desc' => 'Scan QR Code'],
                                'SHOPEEPAY' => ['icon' => 'fas fa-wallet', 'name' => 'ShopeePay', 'desc' => 'E-wallet Shopee'],
                                'SEABANK' => ['icon' => 'fas fa-university', 'name' => 'SeaBank', 'desc' => 'Digital Banking'],
                                'BRI' => ['icon' => 'fas fa-university', 'name' => 'BRI', 'desc' => 'Bank BRI'],
                                'BCA' => ['icon' => 'fas fa-university', 'name' => 'BCA', 'desc' => 'Bank BCA'],
                                'MIDTRANS' => ['icon' => 'fas fa-credit-card', 'name' => 'Midtrans Payment Gateway', 'desc' => 'Kartu Kredit, E-wallet, Virtual Account, dll']
                            ];
                            $payment = $paymentMethods[$order->payment_method] ?? ['icon' => 'fas fa-credit-card', 'name' => $order->payment_method, 'desc' => 'Metode pembayaran'];
                        @endphp
                        <i class="{{ $payment['icon'] }} {{ $order->status === 'cancelled' ? 'text-gray-500' : 'text-blue-500' }} mr-2"></i>
                        <div>
                            <p class="font-medium {{ $order->status === 'cancelled' ? 'text-gray-900' : 'text-blue-900' }}">Metode Pembayaran: {{ $payment['name'] }}</p>
                            <p class="text-sm {{ $order->status === 'cancelled' ? 'text-gray-600' : 'text-blue-700' }}">{{ $payment['desc'] }}</p>
                        </div>
                    </div>
                </div>

                <!-- Payment Status -->
                @if($order->status === 'cancelled')
                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-ban text-gray-500 mr-2"></i>
                        <div>
                            <p class="font-medium text-gray-900">
                                Status Pembayaran: Tidak Berlaku
                            </p>
                            <p class="text-sm text-gray-600">
                                Pembayaran tidak diperlukan karena pesanan telah dibatalkan
                            </p>
                        </div>
                    </div>
                </div>
                @else
                <div class="mt-4 p-4 {{ $order->payment_status === 'paid' ? 'bg-green-50' : 'bg-yellow-50' }} rounded-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas {{ $order->payment_status === 'paid' ? 'fa-check-circle text-green-500' : 'fa-clock text-yellow-500' }} mr-2"></i>
                            <div>
                                <p class="font-medium {{ $order->payment_status === 'paid' ? 'text-green-900' : 'text-yellow-900' }}">
                                    Status Pembayaran: {{ $order->payment_status === 'paid' ? 'Sudah Dibayar' : 'Belum Dibayar' }}
                                </p>
                                <p class="text-sm {{ $order->payment_status === 'paid' ? 'text-green-700' : 'text-yellow-700' }}">
                                    {{ $order->payment_status === 'paid' ? 'Pembayaran sudah dikonfirmasi' : 'Silakan lakukan pembayaran sesuai metode yang dipilih' }}
                                </p>
                            </div>
                        </div>
                        @if($order->payment_status === 'pending' && $order->payment_method !== 'COD')
                        <a href="{{ route('payment.show', $order->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                            <i class="fas fa-credit-card mr-1"></i>Bayar Sekarang
                        </a>
                        @endif
                    </div>
                </div>
                @endif

                @if($order->status === 'pending')
                <div class="mt-4 p-4 bg-yellow-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-clock text-yellow-500 mr-2"></i>
                        <div>
                            <p class="font-medium text-yellow-900">Pesanan Sedang Diproses</p>
                            <p class="text-sm text-yellow-700">Admin akan memproses pesanan Anda segera</p>
                        </div>
                    </div>
                </div>
                @elseif($order->status === 'ready')
                <div class="mt-4 p-4 bg-green-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <div>
                            <p class="font-medium text-green-900">Pesanan Siap Diambil</p>
                            <p class="text-sm text-green-700">Silakan datang ke toko untuk mengambil pesanan Anda</p>
                        </div>
                    </div>
                </div>
                @elseif($order->status === 'completed')
                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-check-double text-gray-500 mr-2"></i>
                        <div>
                            <p class="font-medium text-gray-900">Pesanan Selesai</p>
                            <p class="text-sm text-gray-600">Terima kasih telah berbelanja di Warung Sembako</p>
                        </div>
                    </div>
                </div>
                @elseif($order->status === 'cancelled')
                <div class="mt-4 p-4 bg-red-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-times-circle text-red-500 mr-2"></i>
                        <div>
                            <p class="font-medium text-red-900">Pesanan Dibatalkan</p>
                            <p class="text-sm text-red-700">Pesanan ini telah dibatalkan</p>
                            @if($order->cancellation_reason)
                            <p class="text-sm text-red-600 mt-1"><strong>Alasan:</strong> {{ $order->cancellation_reason }}</p>
                            @endif
                            @if($order->cancelled_at)
                            <p class="text-sm text-red-600"><strong>Dibatalkan pada:</strong> {{ $order->cancelled_at->format('d M Y H:i') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Cancel Order Button (only for pending orders that can be cancelled) -->
                @if($order->canBeCancelled())
                <div class="mt-6">
                    <button onclick="showCancelModal()" class="w-full px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors">
                        <i class="fas fa-times mr-2"></i>Batalkan Pesanan
                    </button>
                </div>
                @endif
            </div>
        </div>

        <div class="mt-6 text-center">
            <a href="{{ route('order.status') }}" class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                <i class="fas fa-search mr-2"></i>Cek Pesanan Lain
            </a>
        </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Overlay for mobile sidebar -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

    <!-- Cancel Order Modal -->
    <div id="cancel-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Batalkan Pesanan</h3>
                </div>
                
                <form id="cancel-form" action="{{ route('order.cancel', $order->id) }}" method="POST">
                    @csrf
                    <div class="p-6">
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 mb-3">
                                Apakah Anda yakin ingin membatalkan pesanan #{{ $order->id }}? 
                                Tindakan ini tidak dapat dibatalkan.
                            </p>
                        </div>
                        
                        <div class="mb-4">
                            <label for="cancellation_reason" class="block text-sm font-medium text-gray-700 mb-2">
                                Alasan Pembatalan <span class="text-red-500">*</span>
                            </label>
                            <textarea 
                                id="cancellation_reason" 
                                name="cancellation_reason" 
                                rows="3" 
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                placeholder="Masukkan alasan pembatalan pesanan..."></textarea>
                        </div>
                    </div>
                    
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" onclick="hideCancelModal()" 
                                class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                            Ya, Batalkan Pesanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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

        // Cancel modal functions
        function showCancelModal() {
            document.getElementById('cancel-modal').classList.remove('hidden');
        }

        function hideCancelModal() {
            document.getElementById('cancel-modal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('cancel-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideCancelModal();
            }
        });
    </script>
</body>
</html>
