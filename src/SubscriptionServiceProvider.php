<?php

declare(strict_types=1);

namespace Moe\Subscription;

use Illuminate\Support\ServiceProvider;
use Moe\Subscription\Services\SubscriptionService;
use Moe\Subscription\Services\SubscriptionValidator;

class SubscriptionServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/moe-subscription.php', 'moe-subscription');

        $this->app->singleton(SubscriptionValidator::class);
        $this->app->singleton(SubscriptionService::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/moe-subscription.php' => config_path('moe-subscription.php'),
            ], 'moe-subscription-config');

            $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        }
    }
}
