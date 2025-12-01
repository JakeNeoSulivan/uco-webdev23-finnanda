<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Elektronik',
                'description' => 'Peralatan elektronik seperti smartphone, laptop, dan tablet'
            ],
            [
                'name' => 'Pakaian',
                'description' => 'Koleksi pakaian pria dan wanita untuk berbagai kesempatan'
            ],
            [
                'name' => 'Makanan & Minuman',
                'description' => 'Aneka makanan dan minuman segar maupun kemasan'
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
