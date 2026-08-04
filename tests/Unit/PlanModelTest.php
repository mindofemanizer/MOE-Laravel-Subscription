<?php

declare(strict_types=1);

use Moe\Subscription\Models\Plan;
use Moe\Subscription\Models\PlanFeature;
use Moe\Subscription\Tests\TestCase;

uses(TestCase::class);

it('creates plan', function () {
    $plan = Plan::create([
        'name' => 'Pro',
        'slug' => 'pro',
        'price' => 150000,
        'interval' => 'month',
    ]);

    expect($plan->name)->toBe('Pro');
    expect((float) $plan->price)->toBe(150000.0);
    expect($plan->is_active)->toBeTrue();
});

it('creates plan with features', function () {
    $plan = Plan::create(['name' => 'Basic', 'slug' => 'basic', 'price' => 0]);
    $plan->features()->createMany([
        ['key' => 'max_clients', 'name' => 'Max Clients', 'is_limited' => true, 'limit_value' => 10],
        ['key' => 'max_staff', 'name' => 'Max Staff', 'is_limited' => true, 'limit_value' => 3],
        ['key' => 'export_pdf', 'name' => 'Export PDF', 'is_limited' => false],
    ]);

    expect($plan->features)->toHaveCount(3);
});

it('finds plan by slug', function () {
    Plan::create(['name' => 'Enterprise', 'slug' => 'enterprise', 'price' => 500000]);

    $plan = Plan::bySlug('enterprise')->first();

    expect($plan)->not->toBeNull();
    expect($plan->name)->toBe('Enterprise');
});

it('scopes active plans', function () {
    Plan::create(['name' => 'A', 'slug' => 'a', 'price' => 0, 'is_active' => true]);
    Plan::create(['name' => 'B', 'slug' => 'b', 'price' => 0, 'is_active' => false]);

    expect(Plan::active()->count())->toBe(1);
});
