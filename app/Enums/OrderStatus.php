<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PendingPayment = 'pending_payment';
    case Paid           = 'paid';
    case Delivered      = 'delivered';
    case Settled        = 'settled';
    case Expired        = 'expired';
    case Cancelled      = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PendingPayment => 'Menunggu Pembayaran',
            self::Paid           => 'Dibayar',
            self::Delivered      => 'Terkirim',
            self::Settled        => 'Selesai',
            self::Expired        => 'Kedaluwarsa',
            self::Cancelled      => 'Dibatalkan',
        };
    }
}
