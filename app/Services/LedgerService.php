<?php

namespace App\Services;

use App\Models\EnergyLedger;
use Illuminate\Support\Facades\DB;

class LedgerService
{
    private const GENESIS_HASH = '0000000000000000000000000000000000000000000000000000000000000000';

    public function record(
        int $fromUserId,
        int $toUserId,
        float $kwhAmount,
        int $pricePerKwh,
        ?int $orderId = null,
    ): EnergyLedger {
        return DB::transaction(function () use ($fromUserId, $toUserId, $kwhAmount, $pricePerKwh, $orderId) {
            $prevHash = EnergyLedger::query()->lockForUpdate()->latest('id')->value('hash')
                ?? self::GENESIS_HASH;

            $payload = [
                'order_id' => $orderId,
                'from' => $fromUserId,
                'to' => $toUserId,
                'kwh' => number_format($kwhAmount, 4, '.', ''),
                'price' => $pricePerKwh,
                'prev_hash' => $prevHash,
                'timestamp' => now()->toISOString(),
            ];

            $hash = hash('sha256', json_encode($payload, JSON_THROW_ON_ERROR));

            return EnergyLedger::create([
                'order_id' => $orderId,
                'from_user_id' => $fromUserId,
                'to_user_id' => $toUserId,
                'kwh_amount' => $kwhAmount,
                'price_per_kwh' => $pricePerKwh,
                'hash' => $hash,
                'prev_hash' => $prevHash,
                'payload' => $payload,
            ]);
        });
    }

    public function verifyChain(): bool
    {
        $expected = self::GENESIS_HASH;

        foreach (EnergyLedger::orderBy('id')->cursor() as $entry) {
            if ($entry->prev_hash !== $expected) {
                return false;
            }

            $recomputed = hash('sha256', json_encode($entry->payload, JSON_THROW_ON_ERROR));
            if ($recomputed !== $entry->hash) {
                return false;
            }

            $expected = $entry->hash;
        }

        return true;
    }
}
