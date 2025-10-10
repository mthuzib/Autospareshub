<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProduct extends Model
{
    protected $fillable = [
        'business_id',
        'product_id',
        'price',
        'stock',
        'warranty',
        'delivery_time'
    ];

    public function business()
{
    return $this->belongsTo(Business::class);
}

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
