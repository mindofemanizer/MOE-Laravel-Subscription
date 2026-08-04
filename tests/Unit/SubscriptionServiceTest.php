<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Moe\Subscription\Facades\Subscription;
use Moe\Subscription\Models\Plan;
use Moe\Subscription\Models\Subscription as SubscriptionModel;
use Moe\Subscription\Services\SubscriptionService;
use Moe\Subscription\Tests\TestCase;
use Moe\Subscription\Tests\Unit\User;

uses(TestCase::class);

beforeEach(function () {
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
    });

    $this->service = app(SubscriptionService::class);
    $this->plan = Plan::create([
        'name' => 'Pro Monthly',
        'slug' => 'pro-monthly',
        'price' => 150000,
        'interval' => 'month',
        'trial_days' => 14,
    ]);
    $this->user = User::create(['name' => 'Budi', 'email' => 'budi@test.com']);
});

it('resolves subscription service', function () {
    expect($this->service)->toBeInstanceOf(SubscriptionService::class);
});

it('subscribes an entity with trial', function () {
    $sub = $this->service->subscribe($this->user, $this->plan);

    expect($sub->status)->toBe('trialing');
    expect($sub->trial_ends_at)->not->toBeNull();
    expect($sub->next_billing_at)->not->toBeNull();
});

it('subscribes without trial when trial days is 0', function () {
    $plan = Plan::create([
        'name' => 'No Trial',
        'slug' => 'no-trial',
        'price' => 50000,
        'interval' => 'month',
        'trial_days' => 0,
    ]);

    $sub = $this->service->subscribe($this->user, $plan);

    expect($sub->status)->toBe('active');
    expect($sub->trial_ends_at)->toBeNull();
});

it('cancels subscription', function () {
    $sub = $this->service->subscribe($this->user, $this->plan);
    $cancelled = $this->service->cancel($sub);

    expect($cancelled->status)->toBe('cancelled');
    expect($cancelled->cancelled_at)->not->toBeNull();
});

it('cancels immediately', function () {
    $sub = $this->service->subscribe($this->user, $this->plan);
    $cancelled = $this->service->cancel($sub, true);

    expect($cancelled->status)->toBe('cancelled');
});

it('renews subscription', function () {
    $sub = $this->service->subscribe($this->user, $this->plan);
    $renewed = $this->service->renew($sub);

    expect($renewed->status)->toBe('active');
    expect($renewed->last_billing_at)->not->toBeNull();
});

it('swaps plan', function () {
    $newPlan = Plan::create([
        'name' => 'Enterprise',
        'slug' => 'enterprise',
        'price' => 500000,
        'interval' => 'month',
    ]);

    $sub = $this->service->subscribe($this->user, $this->plan);
    $swapped = $this->service->swap($sub, $newPlan);

    expect($swapped->plan_id)->toBe($newPlan->id);
});

it('marks past due and expired', function () {
    $sub = $this->service->subscribe($this->user, $this->plan);

    expect($this->service->markPastDue($sub)->status)->toBe('past_due');
    expect($this->service->expire($sub)->status)->toBe('expired');
});

it('facade delegates to service', function () {
    $sub = Subscription::subscribe($this->user, $this->plan);

    expect($sub)->toBeInstanceOf(SubscriptionModel::class);
    expect(Subscription::cancel($sub)->status)->toBe('cancelled');
});
