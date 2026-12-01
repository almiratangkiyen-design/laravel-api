<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('purchase_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained()->cascadeOnDelete();
            $table->char('product_code', 12);
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 7, 2);
            $table->decimal('subtotal', 9, 2);
            $table->timestamps();

            $table->foreign('product_code')->references('code')->on('products');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_products');
    }
};
