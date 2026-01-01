<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Wireless Bluetooth Headphones',
                'description' => 'High-quality wireless headphones with noise cancellation and 30-hour battery life.',
                'price' => 79.99,
                'stock_quantity' => 50,
            ],
            [
                'name' => 'Smart Watch Pro',
                'description' => 'Feature-packed smartwatch with health tracking, GPS, and water resistance.',
                'price' => 249.99,
                'stock_quantity' => 25,
            ],
            [
                'name' => 'Portable Power Bank 20000mAh',
                'description' => 'Fast-charging portable battery with dual USB ports and LED display.',
                'price' => 39.99,
                'stock_quantity' => 100,
            ],
            [
                'name' => 'USB-C Hub 7-in-1',
                'description' => 'Multi-port USB-C adapter with HDMI, USB 3.0, SD card reader, and more.',
                'price' => 45.99,
                'stock_quantity' => 8,
            ],
            [
                'name' => 'Mechanical Gaming Keyboard',
                'description' => 'RGB backlit mechanical keyboard with customizable keys and wrist rest.',
                'price' => 129.99,
                'stock_quantity' => 30,
            ],
            [
                'name' => 'Wireless Gaming Mouse',
                'description' => 'Precision wireless mouse with adjustable DPI and programmable buttons.',
                'price' => 59.99,
                'stock_quantity' => 45,
            ],
            [
                'name' => '4K Webcam',
                'description' => 'Crystal clear 4K webcam with auto-focus and built-in microphone.',
                'price' => 89.99,
                'stock_quantity' => 5,
            ],
            [
                'name' => 'Laptop Stand Aluminum',
                'description' => 'Ergonomic adjustable laptop stand with cooling ventilation.',
                'price' => 34.99,
                'stock_quantity' => 60,
            ],
            [
                'name' => 'Desk Mat XXL',
                'description' => 'Extra large gaming desk mat with non-slip rubber base and stitched edges.',
                'price' => 24.99,
                'stock_quantity' => 0,
            ],
            [
                'name' => 'Blue Light Blocking Glasses',
                'description' => 'Stylish glasses that filter harmful blue light from screens.',
                'price' => 19.99,
                'stock_quantity' => 75,
            ],
            [
                'name' => 'Phone Stand with Wireless Charger',
                'description' => 'Fast wireless charging stand compatible with all Qi-enabled devices.',
                'price' => 29.99,
                'stock_quantity' => 40,
            ],
            [
                'name' => 'Cable Management Box',
                'description' => 'Hide and organize messy cables with this sleek cable management solution.',
                'price' => 15.99,
                'stock_quantity' => 90,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
