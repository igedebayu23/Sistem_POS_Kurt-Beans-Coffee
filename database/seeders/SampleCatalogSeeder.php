<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SampleCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'Espresso Based' => [
                ['name' => 'Americano', 'price' => 22000],
                ['name' => 'Cafe Latte', 'price' => 26000],
                ['name' => 'Cappuccino', 'price' => 26000],
                ['name' => 'Caramel Macchiato', 'price' => 30000],
            ],
            'Non-Coffee' => [
                ['name' => 'Matcha Latte', 'price' => 28000],
                ['name' => 'Chocolate Signature', 'price' => 27000],
                ['name' => 'Red Velvet Latte', 'price' => 28000],
            ],
            'Manual Brew' => [
                ['name' => 'V60 Arabika Gayo', 'price' => 30000],
                ['name' => 'Japanese Iced Coffee', 'price' => 32000],
            ],
            'Snack' => [
                ['name' => 'Butter Croissant', 'price' => 22000],
                ['name' => 'Banana Bread', 'price' => 20000],
            ],
        ];

        foreach ($catalog as $categoryName => $items) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName]
            );

            foreach ($items as $item) {
                Product::firstOrCreate(
                    ['category_id' => $category->id, 'name' => $item['name']],
                    ['price' => $item['price'], 'is_available' => true]
                );
            }
        }

        $ingredients = [
            ['name' => 'Biji Kopi Arabika', 'unit' => 'gram', 'current_stock' => 2000],
            ['name' => 'Susu UHT Full Cream', 'unit' => 'ml', 'current_stock' => 5000],
            ['name' => 'Sirup Caramel', 'unit' => 'ml', 'current_stock' => 750],
            ['name' => 'Cup 16oz', 'unit' => 'pcs', 'current_stock' => 200],
        ];

        foreach ($ingredients as $ing) {
            Ingredient::firstOrCreate(
                ['name' => $ing['name']],
                ['unit' => $ing['unit'], 'current_stock' => $ing['current_stock']]
            );
        }
    }
}
