<?php

namespace App\Http\Controllers;
use App\Models\Product;

class ProductController extends Controller
{
   // Display all products
    public function index()
    {
        $products = Product::all();

        // Associative Array
        $result = [];

        // Foreach Loop
        foreach ($products as $product) {
            $result[] = [
                'id' => $product->id,
                'name' => $this->formatProductName($product->name),
                'slug' => $product->slug,
                'category' => $product->category,
                'price' => $product->price,
                'quantity' => $product->quantity,
                'status' => $product->status,
            ];
        }

        // For Loop
        $numbers = [];

        for ($i = 1; $i <= 5; $i++) {
            $numbers[] = $i;
        }

        return response()->json([
            'status' => true,
            'numbers' => $numbers,
            'data' => $result
        ], 200);
    }

    // Display a single product using its slug
    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)->first();

        // Check if product exists
        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'id' => $product->id,
                'name' => $this->formatProductName($product->name),
                'slug' => $product->slug,
                'category' => $product->category,
                'price' => $product->price,
                'quantity' => $product->quantity,
                'status' => $product->status,
            ]
        ], 200);
    }

    // User-defined Function
    private function formatProductName($name)
    {
        return ucwords(
            strtolower(
                trim($name)
            )
        );
    }
}