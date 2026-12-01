<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchaseRequest;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseProduct;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
    // Purchases of the signed-in user (12 per page)
    public function index(Request $request): JsonResponse
    {
        $purchases = Purchase::with('items.product')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(12);

        return response()->json($purchases, 200);
    }

    // Body: { "items": [ { "product_code": "PRD-000001", "quantity": 2 } ] }
    public function store(StorePurchaseRequest $request): JsonResponse
    {
        // Merge duplicate product codes into one line item
        $items = collect($request->validated()['items'])
            ->groupBy('product_code')
            ->map(fn ($rows, $code) => [
                'product_code' => $code,
                'quantity' => $rows->sum('quantity'),
            ])
            ->values();

        $purchase = DB::transaction(function () use ($request, $items) {
            $products = Product::whereIn('code', $items->pluck('product_code'))
                ->lockForUpdate()
                ->get()
                ->keyBy('code');

            $purchase = Purchase::create([
                'user_id' => $request->user()->id,
                'total_amount' => 0,
                'purchased_at' => now(),
            ]);

            $total = 0;

            foreach ($items as $item) {
                $product = $products[$item['product_code']];

                if ($product->inventory_quantity < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => ["Not enough stock for {$product->name}."],
                    ]);
                }

                $subtotal = round((float) $product->price * $item['quantity'], 2);

                PurchaseProduct::create([
                    'purchase_id' => $purchase->id,
                    'product_code' => $product->code,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                $product->decrement('inventory_quantity', $item['quantity']);
                $total += $subtotal;
            }

            $purchase->update(['total_amount' => $total]);

            return $purchase;
        });

        return response()->json([
            'message' => 'Purchase completed successfully!',
            'purchase' => $purchase->load('items.product'),
        ], 201);
    }

    public function show(Request $request, Purchase $purchase): JsonResponse
    {
        abort_if($purchase->user_id !== $request->user()->id, 403, 'This purchase is not yours.');

        return response()->json(['data' => $purchase->load('items.product')], 200);
    }
}
