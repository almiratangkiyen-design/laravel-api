<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = ['user_id', 'street_address', 'city', 'state', 'zip'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
