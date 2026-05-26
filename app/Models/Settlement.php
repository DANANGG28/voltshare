<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Settlement extends Model
{
    use HasFactory;

    protected $fillable = [
        'period', 'prosumer_id', 'total_kwh',
        'gross_amount', 'platform_fee', 'toll_fee',
        'net_payout', 'status', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'total_kwh' => 'decimal:4',
            'gross_amount' => 'integer',
            'platform_fee' => 'integer',
            'toll_fee' => 'integer',
            'net_payout' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function prosumer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'prosumer_id');
    }
}
