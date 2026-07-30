<?php

declare(strict_types=1);

namespace MOE\Subscription\Facades;

use Illuminate\Support\Facades\Facade;
use MOE\Subscription\Services\SubscriptionService;

/**
 * @method static \MOE\Subscription\Models\Subscription subscribe(mixed $subscribable, \MOE\Subscription\Models\Plan $plan, ?array $options = [])
 * @method static \MOE\Subscription\Models\Subscription cancel(\MOE\Subscription\Models\Subscription $subscription, ?bool $immediately = false)
 * @method static \MOE\Subscription\Models\Subscription resume(\MOE\Subscription\Models\Subscription $subscription)
 * @method static \MOE\Subscription\Models\Subscription swap(\MOE\Subscription\Models\Subscription $subscription, \MOE\Subscription\Models\Plan $newPlan)
 * @method static \MOE\Subscription\Models\Subscription renew(\MOE\Subscription\Models\Subscription $subscription)
 * @method static \MOE\Subscription\Models\Subscription markPastDue(\MOE\Subscription\Models\Subscription $subscription)
 * @method static \MOE\Subscription\Models\Subscription expire(\MOE\Subscription\Models\Subscription $subscription)
 * @method static \MOE\Subscription\Services\SubscriptionValidator validator()
 */
class Subscription extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SubscriptionService::class;
    }
}
