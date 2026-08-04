<?php

declare(strict_types=1);

namespace Moe\Subscription\Services;

use Moe\Subscription\Models\Plan;
use Moe\Subscription\Models\PlanFeature;
use Moe\Subscription\Models\Subscription;
use Moe\Subscription\Models\SubscriptionUsage;

class SubscriptionValidator
{
    public function canUseFeature(Subscription $subscription, string $featureKey, float $quantity = 1): bool
    {
        $feature = PlanFeature::where('plan_id', $subscription->plan_id)
            ->where('key', $featureKey)
            ->first();

        if (! $feature || ! $feature->is_limited) {
            return true;
        }

        $usage = SubscriptionUsage::where('subscription_id', $subscription->id)
            ->where('feature_key', $featureKey)
            ->currentPeriod()
            ->first();

        $used = $usage?->used ?? 0;

        return ($used + $quantity) <= ($feature->limit_value ?? 0);
    }

    public function usageRemaining(Subscription $subscription, string $featureKey): float
    {
        $feature = PlanFeature::where('plan_id', $subscription->plan_id)
            ->where('key', $featureKey)
            ->first();

        if (! $feature || ! $feature->is_limited) {
            return -1;
        }

        $usage = SubscriptionUsage::where('subscription_id', $subscription->id)
            ->where('feature_key', $featureKey)
            ->currentPeriod()
            ->first();

        return ($feature->limit_value ?? 0) - ($usage?->used ?? 0);
    }

    public function recordUsage(Subscription $subscription, string $featureKey, float $quantity = 1): SubscriptionUsage
    {
        $periodStart = now()->startOfMonth();
        $periodEnd = now()->endOfMonth();

        $usage = SubscriptionUsage::firstOrCreate(
            [
                'subscription_id' => $subscription->id,
                'feature_key' => $featureKey,
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
            ],
            ['used' => 0, 'limit' => 0],
        );

        $usage->increment('used', $quantity);

        return $usage->fresh();
    }

    public function resetMonthlyUsage(Subscription $subscription): void
    {
        SubscriptionUsage::where('subscription_id', $subscription->id)
            ->where('period_end', '<', now()->startOfMonth())
            ->delete();
    }
}
