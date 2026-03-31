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
                    <a href="{{ route('admin.orders.index') }}" class="p-2 text-gray-600 hover:text-gray-900">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <h1 class="text-2xl font-bold text-green-600 ml-2">
                        <i class="fas fa-receipt mr-2"></i>Detail Pesanan #{{ $order->id }}
                    </h1>
                </div>
                <div class="flex items-center space-x-4">
                    <button onclick="updateStatus({{ $order->id }}, '{{ $order->status }}')" class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700">
                        <i class="fas fa-edit mr-2"></i>Update Status
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-md">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Order Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Customer Info -->
                <div class="bg-white shadow-md rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Informasi Pelanggan</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Nama Lengkap</p>
                                <p class="font-medium text-gray-900">{{ $order->customer_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Nomor HP</p>
                                <p class="font-medium text-gray-900">{{ $order->phone }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="bg-white shadow-md rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Item Pesanan</h3>
                    </div>
                    <div class="divide-y divide-gray-200">
                        @foreach($order->orderItems as $item)
                        <div class="p-6 flex items-center space-x-4">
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
            </div>

            <!-- Order Summary -->
            <div class="space-y-6">
                <!-- Status Card -->
                <div class="bg-white shadow-md rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Status Pesanan</h3>
                    </div>
                    <div class="p-6">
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
                        <span class="px-3 py-2 text-sm font-medium rounded-full {{ $statusColors[$order->status] }}">
                            {{ $statusLabels[$order->status] }}
                        </span>
                        
                        @if($order->status === 'cancelled')
                        <div class="mt-4 p-4 bg-red-50 rounded-lg">
                            <h4 class="font-medium text-red-900 mb-2">Informasi Pembatalan</h4>
                            @if($order->cancellation_reason)
                            <p class="text-sm text-red-800 mb-2"><strong>Alasan:</strong> {{ $order->cancellation_reason }}</p>
                            @endif
                            @if($order->cancelled_at)
                            <p class="text-sm text-red-800 mb-2"><strong>Dibatalkan pada:</strong> {{ $order->cancelled_at->format('d M Y H:i') }}</p>
                            @endif
                            @if($order->cancelled_by)
                            <p class="text-sm text-red-800"><strong>Dibatalkan oleh:</strong> {{ $order->cancelled_by === 'user' ? 'Pelanggan' : 'Admin' }}</p>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="bg-white shadow-md rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Ringkasan Pesanan</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal:</span>
                            <span class="font-medium">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Metode Pembayaran:</span>
                            <div class="flex items-center">
                                @php
                                    $paymentMethods = [
                                        'COD' => ['icon' => 'fas fa-money-bill-wave', 'name' => 'Bayar di Tempat (COD)', 'color' => 'text-green-600'],
                                        'DANA' => ['icon' => 'fas fa-mobile-alt', 'name' => 'DANA', 'color' => 'text-blue-600'],
                                        'QRIS' => ['icon' => 'fas fa-qrcode', 'name' => 'QRIS', 'color' => 'text-purple-600'],
                                        'SHOPEEPAY' => ['icon' => 'fas fa-wallet', 'name' => 'ShopeePay', 'color' => 'text-orange-600'],
                                        'SEABANK' => ['icon' => 'fas fa-university', 'name' => 'SeaBank', 'color' => 'text-cyan-600'],
                                        'BRI' => ['icon' => 'fas fa-university', 'name' => 'BRI', 'color' => 'text-red-600'],
                                        'BCA' => ['icon' => 'fas fa-university', 'name' => 'BCA', 'color' => 'text-blue-600']
                                    ];
                                    $payment = $paymentMethods[$order->payment_method] ?? ['icon' => 'fas fa-credit-card', 'name' => $order->payment_method, 'color' => 'text-gray-600'];
                                @endphp
                                <i class="{{ $payment['icon'] }} {{ $payment['color'] }} mr-2"></i>
                                <span class="font-medium">{{ $payment['name'] }}</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Status Pembayaran:</span>
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-800' : ($order->payment_status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ $order->payment_status === 'paid' ? 'Sudah Dibayar' : ($order->payment_status === 'failed' ? 'Gagal' : 'Belum Dibayar') }}
                            </span>
                        </div>
                        <div class="border-t pt-4">
                            <div class="flex justify-between text-lg font-semibold">
                                <span>Total:</span>
                                <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Info -->
                <div class="bg-white shadow-md rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Informasi Pesanan</h3>
                    </div>
                    <div class="p-6 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">ID Pesanan:</span>
                            <span class="font-medium">#{{ $order->id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tanggal:</span>
                            <span class="font-medium">{{ $order->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Waktu:</span>
                            <span class="font-medium">{{ $order->created_at->format('H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Update Modal -->
    <div id="status-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Update Status Pesanan</h3>
                </div>
                
                <form id="status-form" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="px-6 py-4">
                        <p class="text-sm text-gray-600 mb-4">Pilih status baru untuk pesanan:</p>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="radio" name="status" value="pending" class="mr-2">
                                <span class="px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">Menunggu Konfirmasi</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="status" value="ready" class="mr-2">
                                <span class="px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">Siap Diambil</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="status" value="completed" class="mr-2">
                                <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Sudah Diambil</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="status" value="cancelled" class="mr-2">
                                <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">Dibatalkan</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                        <button type="button" onclick="closeStatusModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-md hover:bg-green-700">
                            Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updateStatus(orderId, currentStatus) {
            document.getElementById('status-form').action = `/admin/orders/${orderId}/status`;
            
            // Set current status as checked
            const radioButtons = document.querySelectorAll('input[name="status"]');
            radioButtons.forEach(radio => {
                radio.checked = radio.value === currentStatus;
            });
            
            document.getElementById('status-modal').classList.remove('hidden');
        }

        function closeStatusModal() {
            document.getElementById('status-modal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('status-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeStatusModal();
            }
        });
    </script>
</body>
</html>
