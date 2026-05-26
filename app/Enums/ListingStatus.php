<?php

namespace App\Enums;

enum ListingStatus: string
{
    case Active          = 'active';
    case PartiallyFilled = 'partially_filled';
    case Closed          = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Active          => 'Aktif',
            self::PartiallyFilled => 'Sebagian Terjual',
            self::Closed          => 'Ditutup',
        };
    }
}
