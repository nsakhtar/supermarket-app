<?php

namespace Database\Seeders;

use App\Models\CalendarEvent;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run additional seeders.
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
            UserSeeder::class
        ]);

        // Create 100 products using the factory.
        $products = Product::factory(100)->create();

        // For each product, create between 1 and 3 associated images.
        foreach ($products as $product) {
            $imageCount = rand(1, 3);
            for ($i = 0; $i < $imageCount; $i++) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'products/stock_product_' . $i . '.png'
                ]);
            }
        }

        // Create 5 calendar events using the factory.
        CalendarEvent::factory(5)->create();
    }
}
