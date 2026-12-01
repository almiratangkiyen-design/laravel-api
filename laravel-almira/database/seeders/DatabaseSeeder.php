<?php

namespace Database\Seeders;
use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        Product::create([
            'name'     => 'Hammer',
            'slug'     => 'hammer',
            'category' => 'Hardware',
            'price'    => 250.00,
            'quantity' => 45,
            'status'   => 'Available',
        ]);

        Product::create([
            'name'     => 'Extension Wire',
            'slug'     => 'extension-wire',
            'category' => 'Electrical',
            'price'    => 450.00,
            'quantity' => 72,
            'status'   => 'Available',
        ]);

    }
}