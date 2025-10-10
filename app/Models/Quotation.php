<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_id',
        'description',
        'status',
        'responded_at',
    ];

    protected $casts = [
        'attachments' => 'array',
        'responded_at' => 'datetime',
    ];

    // Relationships

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function responses()
    {
        return $this->hasMany(QuotationResponse::class);
    }

    // Accessors

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isResponded(): bool
    {
        return $this->status === 'responded';
    }

    public function latestResponse()
    {
        return $this->responses()->latest()->first();
    }
    public function items()
    {
        return $this->hasMany(QuotationItem::class);
    }
}
