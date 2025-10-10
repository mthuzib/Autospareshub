<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
    'name',
    'description',
    'type',
    'category_id',
    'brand',
    'model',
    'year_range',
    'image',
    'created_by'
];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function vendorProducts()
    {
        return $this->hasMany(BusinessProduct::class);
    }
    public function vendors()
    {
        return $this->belongsToMany(Business::class, 'business_products')
            ->withPivot(['price', 'stock', 'active'])
            ->withTimestamps();
    }
    public function createdBy()
    {
    return $this->belongsTo(User::class, 'created_by');
    }
}
