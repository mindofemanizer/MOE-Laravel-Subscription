<?php

declare(strict_types=1);

namespace Moe\Subscription\Traits;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Moe\Subscription\Models\Plan;
use Moe\Subscription\Models\Subscription;

trait Subscribable
{
    public function subscriptions(): MorphMany
    {
        return $this->morphMany(Subscription::class, 'subscribable');
    }

    public function activeSubscription(): MorphOne
    {
        return $this->morphOne(Subscription::class, 'subscribable')
            ->whereIn('status', ['trialing', 'active', 'past_due']);
    }

    public function subscribed(?string $planSlug = null): bool
    {
        $query = $this->subscriptions()
            ->whereIn('status', ['trialing', 'active', 'past_due']);

        if ($planSlug) {
            $query->whereHas('plan', fn ($q) => $q->where('slug', $planSlug));
        }

        return $query->exists();
    }

    public function subscribeTo(Plan $plan, ?array $options = []): Subscription
    {
        return app(\Moe\Subscription\Services\SubscriptionService::class)
            ->subscribe($this, $plan, $options);
    }
}
