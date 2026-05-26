<?php

namespace App\Services;

use App\Models\EnergyWallet;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class WalletService
{
    public function ensure(User $user): EnergyWallet
    {
        return EnergyWallet::firstOrCreate(['user_id' => $user->id]);
    }

    public function credit(User $user, float $kwh): EnergyWallet
    {
        return DB::transaction(function () use ($user, $kwh) {
            $wallet = EnergyWallet::query()->lockForUpdate()->firstOrCreate(['user_id' => $user->id]);
            $wallet->increment('available_kwh', $kwh);
            return $wallet->refresh();
        });
    }

    public function debit(User $user, float $kwh): EnergyWallet
    {
        return DB::transaction(function () use ($user, $kwh) {
            $wallet = EnergyWallet::query()->lockForUpdate()->where('user_id', $user->id)->firstOrFail();

            if ((float) $wallet->available_kwh < $kwh) {
                throw new RuntimeException('Saldo kWh tidak mencukupi.');
            }

            $wallet->decrement('available_kwh', $kwh);
            return $wallet->refresh();
        });
    }
}
