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
            // Elektronik (category_id: 1)
            ['name' => 'Samsung Galaxy S23', 'description' => 'Smartphone flagship dengan layar AMOLED 6.1 inch dan kamera 50MP', 'price' => 12999000, 'stock' => 15, 'category_id' => 1],
            ['name' => 'iPhone 14 Pro', 'description' => 'iPhone terbaru dengan chip A16 Bionic dan Dynamic Island', 'price' => 17999000, 'stock' => 10, 'category_id' => 1],
            ['name' => 'MacBook Air M2', 'description' => 'Laptop tipis dan ringan dengan chip M2 yang powerful', 'price' => 18999000, 'category_id' => 1],
            ['name' => 'Asus ROG Zephyrus', 'description' => 'Laptop gaming dengan RTX 4070 dan layar 165Hz', 'price' => 25999000, 'category_id' => 1],
            ['name' => 'Sony WH-1000XM5', 'description' => 'Headphone noise cancelling terbaik dengan audio berkualitas tinggi', 'price' => 5499000, 'category_id' => 1],
            ['name' => 'iPad Pro 12.9"', 'description' => 'Tablet premium dengan chip M2 dan layar Liquid Retina XDR', 'price' => 16999000, 'category_id' => 1],
            ['name' => 'Samsung TV 55" QLED', 'description' => 'Smart TV dengan teknologi Quantum Dot dan 4K resolution', 'price' => 10999000, 'category_id' => 1],
            ['name' => 'Canon EOS R6', 'description' => 'Kamera mirrorless full-frame dengan sensor 20MP dan IBIS', 'price' => 29999000, 'category_id' => 1],
            ['name' => 'Nintendo Switch OLED', 'description' => 'Konsol gaming hybrid dengan layar OLED 7 inch', 'price' => 4799000, 'category_id' => 1],
            ['name' => 'Apple Watch Series 8', 'description' => 'Smartwatch dengan sensor suhu dan crash detection', 'price' => 6299000, 'category_id' => 1],

            // Pakaian (category_id: 2)
            ['name' => 'Kemeja Formal Pria', 'description' => 'Kemeja lengan panjang berbahan katun premium untuk acara formal', 'price' => 299000, 'category_id' => 2],
            ['name' => 'Dress Wanita Elegan', 'description' => 'Dress midi dengan motif floral untuk berbagai acara', 'price' => 459000, 'category_id' => 2],
            ['name' => 'Jaket Denim', 'description' => 'Jaket denim klasik yang cocok untuk gaya kasual', 'price' => 349000, 'category_id' => 2],
            ['name' => 'Celana Jeans Slim Fit', 'description' => 'Celana jeans dengan potongan slim fit yang nyaman', 'price' => 399000, 'category_id' => 2],
            ['name' => 'Kaos Polos Premium', 'description' => 'Kaos berbahan combed 30s dengan berbagai pilihan warna', 'price' => 89000, 'category_id' => 2],
            ['name' => 'Blazer Wanita', 'description' => 'Blazer formal untuk tampilan profesional', 'price' => 599000, 'category_id' => 2],
            ['name' => 'Rok Plisket', 'description' => 'Rok plisket midi yang cocok untuk ke kantor atau acara santai', 'price' => 279000, 'category_id' => 2],
            ['name' => 'Sweater Rajut', 'description' => 'Sweater hangat dengan desain rajut yang stylish', 'price' => 329000, 'category_id' => 2],
            ['name' => 'Hoodie Premium', 'description' => 'Hoodie berbahan fleece dengan kualitas premium', 'price' => 379000, 'category_id' => 2],
            ['name' => 'Sepatu Sneakers', 'description' => 'Sneakers kasual yang nyaman untuk aktivitas sehari-hari', 'price' => 549000, 'category_id' => 2],

            // Makanan & Minuman (category_id: 3)
            ['name' => 'Kopi Arabika Premium', 'description' => 'Biji kopi arabika pilihan dari dataran tinggi Gayo', 'price' => 125000, 'category_id' => 3],
            ['name' => 'Teh Hijau Organik', 'description' => 'Teh hijau organik kaya antioksidan', 'price' => 85000, 'category_id' => 3],
            ['name' => 'Cokelat Belgia', 'description' => 'Cokelat premium dari Belgia dengan kadar kakao 70%', 'price' => 159000, 'category_id' => 3],
            ['name' => 'Madu Murni', 'description' => 'Madu murni dari hutan tropis tanpa campuran', 'price' => 95000, 'category_id' => 3],
            ['name' => 'Olive Oil Extra Virgin', 'description' => 'Minyak zaitun murni untuk memasak dan kesehatan', 'price' => 189000, 'category_id' => 3],
            ['name' => 'Granola Sereal', 'description' => 'Sereal granola dengan buah kering dan kacang', 'price' => 65000, 'category_id' => 3],
            ['name' => 'Susu Almond', 'description' => 'Susu almond organik tanpa gula tambahan', 'price' => 45000, 'category_id' => 3],
            ['name' => 'Keripik Kentang Premium', 'description' => 'Keripik kentang renyah dengan berbagai varian rasa', 'price' => 35000, 'category_id' => 3],
            ['name' => 'Jus Buah Segar', 'description' => 'Jus buah tanpa pengawet dan gula tambahan', 'price' => 25000, 'category_id' => 3],
            ['name' => 'Kacang Almond Panggang', 'description' => 'Kacang almond panggang tanpa garam untuk camilan sehat', 'price' => 75000, 'category_id' => 3],
        ];

        foreach ($products as $product) {
            if (!isset($product['stock'])) {
                $product['stock'] = rand(5, 50);
            }
            Product::create($product);
        }
    }
}
