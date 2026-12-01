<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Test account:  test@example.com / password123
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => 'password123']
        );

        // 14 sample products (12 per page -> shows the pagination)
        $products = [
            ['Wireless Mouse', 'Logitech', 'Ergonomic 2.4GHz wireless mouse.', 15.99, 9.50, 40],
            ['Mechanical Keyboard', 'Keychron', 'Hot-swappable mechanical keyboard.', 79.00, 52.00, 25],
            ['USB-C Hub', 'Anker', '7-in-1 USB-C hub with HDMI.', 35.50, 22.00, 60],
            ['27" Monitor', 'Dell', 'Full HD IPS monitor.', 189.99, 140.00, 12],
            ['Laptop Stand', 'Rain Design', 'Aluminum adjustable laptop stand.', 29.99, 17.00, 33],
            ['Webcam 1080p', 'Logitech', 'Full HD webcam with microphone.', 49.99, 31.00, 28],
            ['Bluetooth Speaker', 'JBL', 'Portable waterproof speaker.', 59.99, 38.00, 18],
            ['Noise Cancelling Headphones', 'Sony', 'Over-ear ANC headphones.', 249.00, 180.00, 10],
            ['External SSD 1TB', 'Samsung', 'Portable SSD, up to 1050MB/s.', 99.99, 70.00, 22],
            ['Power Bank 20000mAh', 'Xiaomi', 'Fast-charging power bank.', 24.99, 14.00, 55],
            ['Gaming Chair', 'Secretlab', 'Ergonomic gaming chair.', 349.00, 260.00, 6],
            ['LED Desk Lamp', 'BenQ', 'Eye-care LED desk lamp.', 39.99, 24.00, 30],
            ['Smart Plug', 'TP-Link', 'Wi-Fi smart plug, app control.', 12.99, 6.50, 80],
            ['Mouse Pad XL', 'Razer', 'Extended speed mouse pad.', 19.99, 10.00, 45],
        ];

        foreach ($products as $i => [$name, $maker, $description, $price, $cost, $qty]) {
            $code = 'PRD-' . str_pad((string) ($i + 1), 6, '0', STR_PAD_LEFT);

            Product::updateOrCreate(['code' => $code], [
                'name' => $name,
                'description' => $description,
                'manufacturer' => $maker,
                'photo' => 'https://placehold.co/280x200?text=' . urlencode($name),
                'price' => $price,
                'cost' => $cost,
                'inventory_quantity' => $qty,
            ]);
        }

        // Sample guest posts (times are stored in UTC; the browser shows local time)
        if (DB::table('posts')->count() === 0) {
            $messages = [
                ['cj', '2026-11-06 13:08:38'],
                ['i need help cj', '2026-11-06 13:09:03'],
                ["i don't know what to do", '2026-11-06 13:09:28'],
                ['you are my only hope', '2026-11-06 13:09:44'],
                ['i hope you found this message', '2026-11-06 13:11:18'],
            ];

            foreach ($messages as [$message, $time]) {
                DB::table('posts')->insert([
                    'user_id' => null,
                    'message' => $message,
                    'created_at' => $time,
                    'updated_at' => $time,
                ]);
            }
        }
    }
}
