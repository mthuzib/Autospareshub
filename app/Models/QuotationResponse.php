<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QuotationResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'quotation_id',
        'business_id',
        'response',
        'price_offer',
        'status',
        'attachments',
    ];

    protected $casts = [
        'attachments' => 'array',
        'price_offer' => 'decimal:2',
    ];

    // Relationships

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    // Accessors

    public function isAccepted(): bool
    {
        return $this->status === 'accepted';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isDeclined(): bool
    {
        return $this->status === 'declined';
    }
}
