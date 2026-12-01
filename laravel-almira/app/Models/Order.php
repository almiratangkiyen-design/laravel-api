<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'date'];

    // Order belongs to a User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Order belongs to many Products (Pivot Table: order_products)
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_products')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
}
