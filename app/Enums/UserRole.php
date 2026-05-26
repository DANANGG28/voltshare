<?php

namespace App\Enums;

enum UserRole: string
{
    case Prosumer = 'prosumer';
    case Consumer = 'consumer';
    case Admin    = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Prosumer => 'Prosumer',
            self::Consumer => 'Consumer',
            self::Admin    => 'Admin',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Prosumer => 'prosumer.dashboard',
            self::Consumer => 'consumer.dashboard',
            self::Admin    => 'admin.dashboard',
        };
    }
}
