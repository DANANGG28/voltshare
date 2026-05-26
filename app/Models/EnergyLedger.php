<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

class EnergyLedger extends Model
{
    use HasFactory;

    protected $table = 'energy_ledger';
    public const UPDATED_AT = null;

    protected $fillable = [
        'order_id', 'from_user_id', 'to_user_id',
        'kwh_amount', 'price_per_kwh',
        'hash', 'prev_hash', 'payload',
    ];

    protected function casts(): array
    {
        return [
            'kwh_amount' => 'decimal:4',
            'price_per_kwh' => 'integer',
            'payload' => 'array',
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (): void {
            throw new RuntimeException('EnergyLedger is immutable: UPDATE forbidden.');
        });

        static::deleting(function (): void {
            throw new RuntimeException('EnergyLedger is immutable: DELETE forbidden.');
        });
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function fromUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }
}
