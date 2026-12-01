
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VariableScopeController;
use App\Http\Controllers\ProductController;

Route::get('/test-api', function () {
    return response()->json([
        'message' => 'API is working!'
    ]);
});

// Local Variable
Route::get('/local-variable', [VariableScopeController::class, 'localVariable']);

// Class Property
Route::get('/global-variable', [VariableScopeController::class, 'globalVariable']);

Route::get('/welcome', [VariableScopeController::class, 'welcome']);

// Function Parameter
Route::get('/greet/{name}', [VariableScopeController::class, 'greet']);

// Product API Routes
Route::get('/products', [ProductController::class, 'index']);

Route::get('/products/{slug}', [ProductController::class, 'show']);