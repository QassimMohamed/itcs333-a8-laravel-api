<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    // Allow mass assignment for name, price, stock
    protected $fillable = ['name', 'price', 'stock'];

    // Return numbers (not strings) in the JSON responses
    protected $casts = [
        'price' => 'float',
        'stock' => 'integer',
    ];
}
