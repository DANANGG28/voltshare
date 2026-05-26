<?php

namespace App\Services;

use App\Models\EscrowTransaction;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class EscrowService
{
    public function hold(Order $order): EscrowTransaction
    {
        return DB::transaction(fn () => EscrowTransaction::updateOrCreate(
            ['order_id' => $order->id],
            [
                'amount' => $order->total,
                'platform_fee' => $order->platform_fee,
                'toll_fee' => $order->toll_fee,
                'payout_amount' => $order->subtotal,
                'status' => 'held',
                'held_at' => now(),
            ],
        ));
    }

    public function release(Order $order): EscrowTransaction
    {
        return DB::transaction(function () use ($order) {
            $escrow = EscrowTransaction::where('order_id', $order->id)->lockForUpdate()->firstOrFail();
            $escrow->update(['status' => 'released', 'released_at' => now()]);
            return $escrow->refresh();
        });
    }
}
