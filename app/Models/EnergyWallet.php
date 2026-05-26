<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EnergyWallet extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'available_kwh', 'reserved_kwh', 'cash_balance'];

    protected function casts(): array
    {
        return [
            'available_kwh' => 'decimal:4',
            'reserved_kwh' => 'decimal:4',
            'cash_balance' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
