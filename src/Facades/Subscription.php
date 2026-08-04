<?php

declare(strict_types=1);

namespace Moe\Subscription\Facades;

use Illuminate\Support\Facades\Facade;
use Moe\Subscription\Services\SubscriptionService;

/**
 * @method static \Moe\Subscription\Models\Subscription subscribe(mixed $subscribable, \Moe\Subscription\Models\Plan $plan, ?array $options = [])
 * @method static \Moe\Subscription\Models\Subscription cancel(\Moe\Subscription\Models\Subscription $subscription, ?bool $immediately = false)
 * @method static \Moe\Subscription\Models\Subscription resume(\Moe\Subscription\Models\Subscription $subscription)
 * @method static \Moe\Subscription\Models\Subscription swap(\Moe\Subscription\Models\Subscription $subscription, \Moe\Subscription\Models\Plan $newPlan)
 * @method static \Moe\Subscription\Models\Subscription renew(\Moe\Subscription\Models\Subscription $subscription)
 * @method static \Moe\Subscription\Models\Subscription markPastDue(\Moe\Subscription\Models\Subscription $subscription)
 * @method static \Moe\Subscription\Models\Subscription expire(\Moe\Subscription\Models\Subscription $subscription)
 * @method static \Moe\Subscription\Services\SubscriptionValidator validator()
 */
class Subscription extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SubscriptionService::class;
    }
}
