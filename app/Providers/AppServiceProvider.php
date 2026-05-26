<?php

namespace App\Providers;

use App\Services\MatchingService;
use App\Services\XenditService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(MatchingService::class, fn ($app) => new MatchingService(
            platformFeePercent: (int) config('services.voltshare.platform_fee_percent', 3),
            tollFeePerKwh: (int) config('services.voltshare.toll_fee_per_kwh', 200),
        ));

        $this->app->singleton(XenditService::class, fn ($app) => new XenditService(
            secretKey: config('services.xendit.secret'),
            webhookToken: config('services.xendit.webhook_token'),
            isProduction: (bool) config('services.xendit.is_production', false),
        ));
    }

    public function boot(): void
    {
        //
    }
}
