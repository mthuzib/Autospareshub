<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'address', 'description', 'logo', 'status', 'owner_id'];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'business_products')
            ->withPivot(['price', 'stock'])
            ->withTimestamps();
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function vendorProducts()
    {
        return $this->hasMany(BusinessProduct::class, 'business_id');
    }
    public function getRevenueAttribute()
{
    return $this->orders()->where('status', 'completed')->sum('total_amount');
}

public function getPendingOrdersCountAttribute()
{
    return $this->orders()->where('status', 'pending')->count();
}

public function getCompletedOrdersCountAttribute()
{
    return $this->orders()->where('status', 'completed')->count();
}
}
