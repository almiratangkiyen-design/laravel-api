<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();

        $result = [];

        foreach ($products as $product) {
            $result[] = [
                'id' => $product->id,
                'name' => $this->formatProductName($product->name),
                'slug' => $product->slug,
                'category' => $product->category,
                'price' => number_format((float) $product->price, 2, '.', ''), 
                'quantity' => (int) $product->quantity,
                'status' => $product->status,
            ];
        }

        // Step 9: For loop example (Temporary)
        $numbers = [];
        for ($i = 1; $i <= 5; $i++) {
            $numbers[] = $i;
        }

        // Step 10 Output Format:
        return response()->json([
            'status' => true,
            'message' => 'Products retrieved successfully.',
            'data' => $result,
        ], 200);
    }

    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)->first();

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Product retrieved successfully.',
            'data' => [
                'id' => $product->id,
                'name' => $this->formatProductName($product->name),
                'slug' => $product->slug,
                'category' => $product->category,
                'price' => number_format((float) $product->price, 2, '.', ''),
                'quantity' => (int) $product->quantity,
                'status' => $product->status,
            ]
        ], 200);
    }

    private function formatProductName($name)
    {
        return ucwords(strtolower(trim($name)));
    }
}