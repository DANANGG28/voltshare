<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code', 'listing_id', 'consumer_id', 'prosumer_id',
        'kwh_amount', 'price_per_kwh', 'subtotal',
        'platform_fee', 'toll_fee', 'total', 'status',
        'xendit_invoice_id', 'xendit_invoice_url',
        'paid_at', 'settled_at', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'kwh_amount' => 'decimal:4',
            'price_per_kwh' => 'integer',
            'subtotal' => 'integer',
            'platform_fee' => 'integer',
            'toll_fee' => 'integer',
            'total' => 'integer',
            'status' => OrderStatus::class,
            'paid_at' => 'datetime',
            'settled_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(EnergyListing::class);
    }

    public function consumer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'consumer_id');
    }

    public function prosumer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'prosumer_id');
    }

    public function escrow(): HasOne
    {
        return $this->hasOne(EscrowTransaction::class);
    }
}
