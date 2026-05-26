<?php

namespace App\Models;

use App\Enums\ListingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EnergyListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'prosumer_id', 'total_kwh', 'remaining_kwh',
        'price_per_kwh', 'status', 'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'total_kwh' => 'decimal:4',
            'remaining_kwh' => 'decimal:4',
            'price_per_kwh' => 'integer',
            'status' => ListingStatus::class,
            'closed_at' => 'datetime',
        ];
    }

    public function prosumer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'prosumer_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
