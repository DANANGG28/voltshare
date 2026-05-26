<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'is_verified',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_verified' => 'boolean',
        ];
    }

    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(EnergyWallet::class);
    }

    public function listings(): HasMany
    {
        return $this->hasMany(EnergyListing::class, 'prosumer_id');
    }

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'consumer_id');
    }

    public function saleOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'prosumer_id');
    }

    public function meterReadings(): HasMany
    {
        return $this->hasMany(MeterReading::class);
    }

    public function isProsumer(): bool
    {
        return $this->role === UserRole::Prosumer;
    }

    public function isConsumer(): bool
    {
        return $this->role === UserRole::Consumer;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }
}
