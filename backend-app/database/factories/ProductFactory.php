<?php

namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        // Indexed Array
        $categories = [
            'Hardware',
            'Electrical',
            'Plumbing'
        ];

        // Multidimensional Array
        // Each product is an associative array
        $products = [
            [
                'category' => $categories[0],
                'name' => 'hammer',
                'price' => 250,
            ],
            [
                'category' => $categories[1],
                'name' => 'extension wire',
                'price' => 450,
            ],
            [
                'category' => $categories[2],
                'name' => 'water pipe',
                'price' => 180,
            ],
        ];

        // Select a random product
        $product = $this->faker->randomElement($products);

        // String Functions
        $name = ucwords(
            strtolower(
                trim($product['name'])
            )
        );

        return [
            'name' => $name,

            // Add random suffix to keep every slug unique
            'slug' => Str::slug($name) . '-' . Str::lower(Str::random(8)),

            'category' => ucwords(
                strtolower(
                    trim($product['category'])
                )
            ),

            'price' => $product['price'],
            'quantity' => $this->faker->numberBetween(1, 100),
            'status' => 'Available',
        ];
    }
}