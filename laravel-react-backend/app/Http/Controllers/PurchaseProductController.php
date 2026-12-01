<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PurchaseProductController extends Controller
{
    // GET /api/purchases/{purchase}/items -> line items (purchase_products) of one purchase
    public function index(Request $request, Purchase $purchase): JsonResponse
    {
        abort_if($purchase->user_id !== $request->user()->id, 403, 'This purchase is not yours.');

        return response()->json($purchase->items()->with('product')->get(), 200);
    }
}
