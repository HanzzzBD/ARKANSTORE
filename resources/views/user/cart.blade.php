<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Warung Sembako</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
                    <a href="{{ route('cart.show') }}" class="block px-4 py-2 text-white bg-green-600 rounded-md">
                        <i class="fas fa-shopping-cart mr-2"></i>Keranjang
                    </a>
                    <a href="{{ route('order.status') }}" class="block px-4 py-2 text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-md transition-colors">
                        <i class="fas fa-clipboard-list mr-2"></i>Pesanan Saya
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <main class="flex-1 lg:ml-0">
            <div class="py-6">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(count($cart) > 0)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">Item dalam Keranjang</h2>
            </div>
            
            <div class="divide-y divide-gray-200">
                @foreach($cart as $item)
                <div class="p-6 flex items-center space-x-4" data-product-id="{{ $item['id'] }}" data-price="{{ $item['price'] }}">
                    <div class="flex-shrink-0">
                        @if($item['image'])
                            <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-20 h-20 object-cover rounded-md">
                        @else
                            <div class="w-20 h-20 bg-gray-200 rounded-md flex items-center justify-center">
                                <i class="fas fa-image text-2xl text-gray-400"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-medium text-gray-900">{{ $item['name'] }}</h3>
                        <p class="text-sm text-gray-500">Rp {{ number_format($item['price'], 0, ',', '.') }} per item</p>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <button onclick="updateQuantity({{ $item['id'] }}, {{ $item['quantity'] - 1 }})" 
                                class="w-8 h-8 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center hover:bg-gray-300">
                            <i class="fas fa-minus text-xs"></i>
                        </button>
                        <span id="quantity-{{ $item['id'] }}" class="w-12 text-center font-medium">{{ $item['quantity'] }}</span>
                        <button onclick="updateQuantity({{ $item['id'] }}, {{ $item['quantity'] + 1 }})" 
                                class="w-8 h-8 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center hover:bg-gray-300">
                            <i class="fas fa-plus text-xs"></i>
                        </button>
                    </div>
                    
                    <div class="text-right">
                        <p class="text-lg font-semibold text-gray-900" id="subtotal-{{ $item['id'] }}">
                            Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                        </p>
                        <button onclick="removeItem({{ $item['id'] }})" 
                                class="text-red-600 hover:text-red-800 text-sm">
                            <i class="fas fa-trash mr-1"></i>Hapus
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-lg font-semibold text-gray-900">Total: <span id="total-amount">Rp {{ number_format($total, 0, ',', '.') }}</span></p>
                    </div>
                    <div class="space-x-4">
                        <a href="{{ route('user.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50">
                            Lanjut Belanja
                        </a>
                        <button onclick="checkout()" class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                            <i class="fas fa-credit-card mr-2"></i>Checkout
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="text-center py-12">
            <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-500 mb-2">Keranjang Kosong</h3>
            <p class="text-gray-400 mb-6">Belum ada item dalam keranjang Anda</p>
            <a href="{{ route('user.index') }}" class="px-6 py-3 bg-green-600 text-white rounded-md hover:bg-green-700">
                <i class="fas fa-arrow-left mr-2"></i>Mulai Belanja
            </a>
        </div>
        @endif
                </div>
            </div>
        </main>
    </div>

    <!-- Overlay for mobile sidebar -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

    <!-- Checkout Modal -->
    <div id="checkout-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Checkout</h3>
                </div>
                
                <form id="checkout-form" action="{{ route('checkout') }}" method="POST">
                    @csrf
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" name="customer_name" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor HP</label>
                            <input type="tel" name="phone" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email (Opsional)</label>
                            <input type="email" name="customer_email" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                   placeholder="email@example.com">
                            <p class="text-xs text-gray-500 mt-1">Email diperlukan untuk pembayaran Midtrans</p>
                        </div>
                        
                        <div class="bg-gray-50 p-4 rounded-md">
                            <h4 class="font-medium text-gray-900 mb-3">Metode Pembayaran</h4>
                            <div class="space-y-3">
                                <!-- COD -->
                                <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-green-50 hover:border-green-300 transition-colors">
                                    <input type="radio" name="payment_method" value="COD" checked class="mr-3 text-green-600 focus:ring-green-500">
                                    <div class="flex items-center">
                                        <i class="fas fa-money-bill-wave text-green-600 mr-3 text-lg"></i>
                                        <div>
                                            <div class="font-medium text-gray-900">Bayar di Tempat (COD)</div>
                                            <div class="text-sm text-gray-500">Pembayaran saat mengambil barang</div>
                                        </div>
                                    </div>
                                </label>

                                <!-- Midtrans -->
                                <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-300 transition-colors">
                                    <input type="radio" name="payment_method" value="MIDTRANS" class="mr-3 text-blue-600 focus:ring-blue-500">
                                    <div class="flex items-center">
                                        <i class="fas fa-credit-card text-blue-600 mr-3 text-lg"></i>
                                        <div>
                                            <div class="font-medium text-gray-900">Midtrans Payment Gateway</div>
                                            <div class="text-sm text-gray-500">Kartu Kredit, E-wallet, Virtual Account, dll</div>
                                        </div>
                                    </div>
                                </label>

                            </div>
                        </div>
                        
                        <div class="border-t pt-4">
                            <div class="flex justify-between text-lg font-semibold">
                                <span>Total:</span>
                                <span id="modal-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" onclick="closeCheckoutModal()" 
                                class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                            Konfirmasi Pesanan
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

        function updateQuantity(productId, newQuantity) {
            if (newQuantity < 0) return;
            
            fetch('{{ route("cart.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: newQuantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (newQuantity === 0) {
                        location.reload();
                    } else {
                        updateCartDisplay(productId, newQuantity);
                    }
                }
            });
        }

        function removeItem(productId) {
            fetch('{{ route("cart.remove") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }

        function updateCartDisplay(productId, quantity) {
            document.getElementById('quantity-' + productId).textContent = quantity;
            
            // Update subtotal - get price from data attribute
            const priceElement = document.querySelector(`[data-product-id="${productId}"]`);
            const price = parseFloat(priceElement.dataset.price);
            const subtotal = price * quantity;
            document.getElementById('subtotal-' + productId).textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            
            // Update total
            updateTotal();
        }

        function updateTotal() {
            let total = 0;
            @if(count($cart) > 0)
            @foreach($cart as $item)
            const quantity{{ $item['id'] }} = parseInt(document.getElementById('quantity-{{ $item['id'] }}').textContent);
            total += {{ $item['price'] }} * quantity{{ $item['id'] }};
            @endforeach
            @endif
            
            document.getElementById('total-amount').textContent = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('modal-total').textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        function checkout() {
            document.getElementById('checkout-modal').classList.remove('hidden');
        }

        function closeCheckoutModal() {
            document.getElementById('checkout-modal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('checkout-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeCheckoutModal();
            }
        });
    </script>
</body>
</html>
