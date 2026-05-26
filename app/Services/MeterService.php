<?php

namespace App\Services;

use App\Models\MeterReading;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class MeterService
{
    public function __construct(private readonly WalletService $wallets) {}

    public function recordReading(User $user, string $meterId, float $surplusKwh, ?Carbon $timestamp = null, array $rawPayload = []): MeterReading
    {
        return DB::transaction(function () use ($user, $meterId, $surplusKwh, $timestamp, $rawPayload) {
            $reading = MeterReading::create([
                'user_id' => $user->id,
                'meter_id' => $meterId,
                'surplus_kwh' => $surplusKwh,
                'reading_at' => $timestamp ?? now(),
                'raw_payload' => $rawPayload,
            ]);

            if ($surplusKwh > 0) {
                $this->wallets->credit($user, $surplusKwh);
            }

            return $reading;
        });
    }
}
