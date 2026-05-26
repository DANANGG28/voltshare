<?php

namespace App\Services;

use App\Enums\ListingStatus;
use App\Enums\OrderStatus;
use App\Models\EnergyListing;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class MatchingService
{
    public function __construct(
        private readonly int $platformFeePercent = 3,
        private readonly int $tollFeePerKwh = 200,
    ) {}

    public function createOrder(User $consumer, EnergyListing $listing, float $kwhAmount): Order
    {
        if ($kwhAmount <= 0) {
            throw new RuntimeException('kWh harus lebih dari 0.');
        }

        return DB::transaction(function () use ($consumer, $listing, $kwhAmount) {
            $listing = EnergyListing::query()->lockForUpdate()->findOrFail($listing->id);

            if ($listing->status === ListingStatus::Closed) {
                throw new RuntimeException('Listing sudah ditutup.');
            }

            if ((float) $listing->remaining_kwh < $kwhAmount) {
                throw new RuntimeException('Stok kWh tidak mencukupi.');
            }

            $price = (int) $listing->price_per_kwh;
            $subtotal = (int) round($kwhAmount * $price);
            $platformFee = (int) round($subtotal * $this->platformFeePercent / 100);
            $tollFee = (int) round($kwhAmount * $this->tollFeePerKwh);
            $total = $subtotal + $platformFee + $tollFee;

            $listing->decrement('remaining_kwh', $kwhAmount);
            $listing->refresh();

            if ((float) $listing->remaining_kwh <= 0) {
                $listing->update(['status' => ListingStatus::Closed, 'closed_at' => now()]);
            } elseif ((float) $listing->remaining_kwh < (float) $listing->total_kwh) {
                $listing->update(['status' => ListingStatus::PartiallyFilled]);
            }

            return Order::create([
                'order_code' => 'VS-' . strtoupper(Str::random(10)),
                'listing_id' => $listing->id,
                'consumer_id' => $consumer->id,
                'prosumer_id' => $listing->prosumer_id,
                'kwh_amount' => $kwhAmount,
                'price_per_kwh' => $price,
                'subtotal' => $subtotal,
                'platform_fee' => $platformFee,
                'toll_fee' => $tollFee,
                'total' => $total,
                'status' => OrderStatus::PendingPayment,
                'expires_at' => now()->addHours(24),
            ]);
        });
    }
}
