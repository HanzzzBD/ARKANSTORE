<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Beras & Biji-bijian
            ['name' => 'Beras Premium 5kg', 'category' => 'Beras & Biji-bijian', 'price' => 45000, 'stock' => 50, 'description' => 'Beras premium kualitas terbaik'],
            ['name' => 'Beras Merah 1kg', 'category' => 'Beras & Biji-bijian', 'price' => 12000, 'stock' => 30, 'description' => 'Beras merah organik sehat'],
            ['name' => 'Jagung Pipil 1kg', 'category' => 'Beras & Biji-bijian', 'price' => 8000, 'stock' => 25, 'description' => 'Jagung pipil segar'],
            ['name' => 'Kacang Hijau 500gr', 'category' => 'Beras & Biji-bijian', 'price' => 15000, 'stock' => 20, 'description' => 'Kacang hijau pilihan'],
            
            // Minyak & Bumbu Dapur
            ['name' => 'Minyak Goreng 1L', 'category' => 'Minyak & Bumbu Dapur', 'price' => 18000, 'stock' => 40, 'description' => 'Minyak goreng berkualitas'],
            ['name' => 'Garam Dapur 1kg', 'category' => 'Minyak & Bumbu Dapur', 'price' => 5000, 'stock' => 60, 'description' => 'Garam dapur halus'],
            ['name' => 'Gula Pasir 1kg', 'category' => 'Minyak & Bumbu Dapur', 'price' => 12000, 'stock' => 35, 'description' => 'Gula pasir putih'],
            ['name' => 'Kecap Manis 500ml', 'category' => 'Minyak & Bumbu Dapur', 'price' => 8000, 'stock' => 25, 'description' => 'Kecap manis asli'],
            
            // Mie & Tepung
            ['name' => 'Mie Instan 1 Dus', 'category' => 'Mie & Tepung', 'price' => 25000, 'stock' => 30, 'description' => 'Mie instan berbagai rasa'],
            ['name' => 'Tepung Terigu 1kg', 'category' => 'Mie & Tepung', 'price' => 10000, 'stock' => 20, 'description' => 'Tepung terigu protein tinggi'],
            ['name' => 'Tepung Tapioka 500gr', 'category' => 'Mie & Tepung', 'price' => 7000, 'stock' => 15, 'description' => 'Tepung tapioka murni'],
            ['name' => 'Mie Kering 500gr', 'category' => 'Mie & Tepung', 'price' => 12000, 'stock' => 18, 'description' => 'Mie kering berkualitas'],
            
            // Minuman & Susu
            ['name' => 'Susu UHT 1L', 'category' => 'Minuman & Susu', 'price' => 15000, 'stock' => 25, 'description' => 'Susu UHT segar'],
            ['name' => 'Teh Celup 1 Kotak', 'category' => 'Minuman & Susu', 'price' => 8000, 'stock' => 30, 'description' => 'Teh celup pilihan'],
            ['name' => 'Kopi Instan 200gr', 'category' => 'Minuman & Susu', 'price' => 12000, 'stock' => 20, 'description' => 'Kopi instan nikmat'],
            ['name' => 'Air Mineral 600ml', 'category' => 'Minuman & Susu', 'price' => 3000, 'stock' => 100, 'description' => 'Air mineral kemasan'],
            
            // Kebutuhan Harian
            ['name' => 'Sabun Mandi 1 Dus', 'category' => 'Kebutuhan Harian', 'price' => 35000, 'stock' => 15, 'description' => 'Sabun mandi berbagai merek'],
            ['name' => 'Shampoo 400ml', 'category' => 'Kebutuhan Harian', 'price' => 18000, 'stock' => 20, 'description' => 'Shampoo perawatan rambut'],
            ['name' => 'Pasta Gigi 150gr', 'category' => 'Kebutuhan Harian', 'price' => 8000, 'stock' => 25, 'description' => 'Pasta gigi perawatan'],
            ['name' => 'Tissue 1 Kotak', 'category' => 'Kebutuhan Harian', 'price' => 12000, 'stock' => 30, 'description' => 'Tissue berkualitas'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
