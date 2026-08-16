<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoryProductSeeder extends Seeder
{
    public function run(): void
    {
        $electronics = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'description' => 'Gadgets and electronic devices'
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'name' => 'Wireless Headphones',
            'slug' => Str::slug('Wireless Headphones'),
            'description' => 'High quality noise cancelling headphones',
            'price' => 199.99,
            'stock_quantity' => 15,
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'name' => 'Smart Watch',
            'slug' => Str::slug('Smart Watch'),
            'description' => 'Fitness tracking smart watch',
            'price' => 149.50,
            'stock_quantity' => 20,
        ]);
    }
}