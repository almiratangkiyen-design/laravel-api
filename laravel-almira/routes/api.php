<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VariableScopeController;
use App\Http\Controllers\PayrollController;
// 1. Controller para sa Activity 3
use App\Http\Controllers\ProductController;
// 2. Controller para sa V1 API (Binigyan ng alias na `V1ProductController`):
use App\Http\Controllers\Api\V1\ProductController as V1ProductController;

Route::get('/local-variable', [VariableScopeController::class, 'localVariable']);
Route::get('/global-variable', [VariableScopeController::class, 'globalVariable']);
Route::get('/welcome', [VariableScopeController::class, 'welcome']);
Route::get('/greet/{name}', [VariableScopeController::class, 'greet']);
// Activity 3  Routes (Lumang Controller)
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{slug}', [ProductController::class, 'show']);
// V1 API Routes (Bagong Controller)
Route::prefix('v1')->group(function () {
    Route::get('/products', [V1ProductController::class, 'index']);
    Route::get('/products/{product}', [V1ProductController::class, 'show'])->name('products.show');
});

Route::post('/payroll/calculate', [PayrollController::class, 'calculate']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// TAMA: Gamitin ang ->group(...) pagkatapos ng prefix()
Route::prefix('/v1')->group(function () {
    
    // Endpoint para sa /api/v1
    Route::get('/', function () {
        return response()->json(['message' => 'API v1 root']);
    });

    Route::get('products/queries', [ProductController::class, 'queries'])->name('products.queries');

    // Standard API resource routes (/api/v1/products)
    Route::apiResource('products', ProductController::class);

    // Route para sa categories
    Route::get('categories/{category}', function ($id) {
        return response()->json(['message' => "Category {$id} endpoint"]);
    })->name('categories.show');
});