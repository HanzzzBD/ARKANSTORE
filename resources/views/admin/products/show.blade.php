<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - Warung Sembako</title>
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
                    <a href="{{ route('admin.products.index') }}" class="p-2 text-gray-600 hover:text-gray-900">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <h1 class="text-2xl font-bold text-green-600 ml-2">
                        <i class="fas fa-eye mr-2"></i>Detail Produk
                    </h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.products.edit', $product) }}" class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700">
                        <i class="fas fa-edit mr-2"></i>Edit Produk
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Informasi Produk</h3>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Gambar Produk -->
                    <div>
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover rounded-lg">
                        @else
                            <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                                <i class="fas fa-image text-6xl text-gray-400"></i>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Detail Produk -->
                    <div class="space-y-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $product->name }}</h2>
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                                {{ $product->category }}
                            </span>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Harga</p>
                                <p class="text-2xl font-bold text-green-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Stok</p>
                                <p class="text-2xl font-bold {{ $product->stock <= 10 ? 'text-red-600' : 'text-gray-900' }}">
                                    {{ $product->stock }} unit
                                </p>
                            </div>
                        </div>
                        
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-2">Deskripsi</p>
                            <p class="text-gray-700">{{ $product->description ?: 'Tidak ada deskripsi' }}</p>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4 text-sm text-gray-500">
                            <div>
                                <p><strong>Dibuat:</strong> {{ $product->created_at->format('d M Y H:i') }}</p>
                            </div>
                            <div>
                                <p><strong>Diupdate:</strong> {{ $product->updated_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.products.index') }}" 
               class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
            </a>
            <a href="{{ route('admin.products.edit', $product) }}" 
               class="px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700">
                <i class="fas fa-edit mr-2"></i>Edit Produk
            </a>
        </div>
    </div>
</body>
</html>
