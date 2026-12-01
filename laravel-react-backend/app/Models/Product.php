<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $primaryKey = 'code';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'code',
        'name',
        'description',
        'manufacturer',
        'photo',
        'price',
        'cost',
        'inventory_quantity',
    ];

    public function purchaseProducts(): HasMany
    {
        return $this->hasMany(PurchaseProduct::class, 'product_code', 'code');
    }
}
