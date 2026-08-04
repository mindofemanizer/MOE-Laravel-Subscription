<?php

declare(strict_types=1);

namespace Moe\Subscription\Services;

use Carbon\Carbon;
use Moe\Subscription\Models\Plan;
use Moe\Subscription\Models\Subscription;

class SubscriptionService
{
    public function __construct(
        protected SubscriptionValidator $validator,
    ) {}

    public function subscribe(mixed $subscribable, Plan $plan, ?array $options = []): Subscription
    {
        $trialDays = $options['trial_days'] ?? $plan->trial_days ?? config('moe-subscription.trial.days', 14);
        $trialEnabled = config('moe-subscription.trial.enabled', true);

        $data = [
            'subscribable_type' => $subscribable->getMorphClass(),
            'subscribable_id' => $subscribable->getKey(),
            'plan_id' => $plan->id,
            'tenant_id' => $options['tenant_id'] ?? null,
            'status' => 'active',
            'starts_at' => now(),
        ];

        if ($trialEnabled && $trialDays > 0) {
            $data['status'] = 'trialing';
            $data['trial_ends_at'] = now()->addDays($trialDays);
        }

        $intervalCount = $plan->interval_count ?: 1;
        $data['ends_at'] = $this->nextBillingDate($plan->interval, $intervalCount, $data['starts_at']);
        $data['next_billing_at'] = $data['ends_at'];
        $data['grace_ends_at'] = $data['ends_at']->copy()->addDays(config('moe-subscription.grace.days', 3));

        return Subscription::create($data);
    }

    public function cancel(Subscription $subscription, ?bool $immediately = false): Subscription
    {
        $subscription->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'ends_at' => $immediately ? now() : $subscription->ends_at,
            'grace_ends_at' => $immediately ? now() : $subscription->grace_ends_at,
        ]);

        return $subscription->fresh();
    }

    public function resume(Subscription $subscription): Subscription
    {
        if (! $subscription->onGrace()) {
            return $subscription;
        }

        $subscription->update([
            'status' => 'active',
            'cancelled_at' => null,
        ]);

        return $subscription->fresh();
    }

    public function swap(Subscription $subscription, Plan $newPlan): Subscription
    {
        $subscription->update([
            'plan_id' => $newPlan->id,
            'ends_at' => $this->nextBillingDate($newPlan->interval, $newPlan->interval_count ?: 1),
            'next_billing_at' => $this->nextBillingDate($newPlan->interval, $newPlan->interval_count ?: 1),
        ]);

        return $subscription->fresh();
    }

    public function renew(Subscription $subscription): Subscription
    {
        $plan = $subscription->plan;
        $intervalCount = $plan->interval_count ?: 1;
        $nextEnd = $this->nextBillingDate($plan->interval, $intervalCount);

        $subscription->update([
            'status' => 'active',
            'last_billing_at' => now(),
            'ends_at' => $nextEnd,
            'next_billing_at' => $nextEnd,
            'grace_ends_at' => $nextEnd->copy()->addDays(config('moe-subscription.grace.days', 3)),
        ]);

        $this->validator->resetMonthlyUsage($subscription);

        return $subscription->fresh();
    }

    public function markPastDue(Subscription $subscription): Subscription
    {
        $subscription->update(['status' => 'past_due']);

        return $subscription->fresh();
    }

    public function expire(Subscription $subscription): Subscription
    {
        $subscription->update(['status' => 'expired']);

        return $subscription->fresh();
    }

    public function validator(): SubscriptionValidator
    {
        return $this->validator;
    }

    protected function nextBillingDate(string $interval, int $intervalCount = 1, ?Carbon $from = null): Carbon
    {
        $date = $from ? $from->copy() : now();

        return match ($interval) {
            'day' => $date->addDays($intervalCount),
            'week' => $date->addWeeks($intervalCount),
            'month' => $date->addMonths($intervalCount),
            'year' => $date->addYears($intervalCount),
            default => $date->addMonth(),
        };
    }
}
