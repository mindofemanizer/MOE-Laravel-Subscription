# MOE Laravel Subscription

Package manajemen subscription untuk Laravel â€” plan, fitur, trial, billing, metered usage.

## Persyaratan

- PHP `^8.2`
- Laravel `^11 | ^12 | ^13`

## Instalasi

```bash
composer require moe/laravel-subscription:dev-main
php artisan vendor:publish --provider="Moe\\Subscription\\SubscriptionServiceProvider" --tag="moe-subscription-config"
php artisan migrate
```

## Mulai Cepat

### 1. Buat Plan

```php
use Moe\Subscription\Models\Plan;

$plan = Plan::create([
    'name' => 'Pro',
    'slug' => 'pro',
    'price' => 150000,
    'interval' => 'month',
    'trial_days' => 14,
]);

$plan->features()->createMany([
    ['key' => 'max_clients', 'name' => 'Max Klien', 'is_limited' => true, 'limit_value' => 50],
    ['key' => 'export_pdf', 'name' => 'Export PDF', 'is_limited' => false],
]);
```

### 2. Subscribe

```php
use Moe\Subscription\Facades\Subscription;

$sub = Subscription::subscribe($user, $plan);
// Status 'trialing' (kalau trial > 0) atau 'active'
```

### 3. Cek subscription

```php
$user->subscribed();           // bool
$user->subscribed('pro');      // cek plan slug
$user->activeSubscription();   // ambil subscription aktif
```

### 4. Cancel / Resume

```php
Subscription::cancel($sub);                 // cancel di akhir periode
Subscription::cancel($sub, true);           // cancel langsung
Subscription::resume($sub);                 // resume grace period
```

### 5. Swap plan

```php
$enterprise = Plan::bySlug('enterprise')->first();
Subscription::swap($sub, $enterprise);
```

### 6. Renew

```php
Subscription::renew($sub);
// Status -> 'active', next_billing_at diperpanjang
```

### 7. Validasi fitur (metered billing)

```php
$validator = Subscription::validator();

if ($validator->canUseFeature($sub, 'max_clients')) {
    $validator->recordUsage($sub, 'max_clients');
} else {
    abort(403, 'Batas klien tercapai');
}

$remaining = $validator->usageRemaining($sub, 'max_clients');
```

## Status Subscription

```
trialing â†’ active â†’ past_due â†’ expired
              â†“
          cancelled (ends_at)
```

## Subscribable (Trait)

```php
use Moe\Subscription\Traits\Subscribable;

class User extends Model
{
    use Subscribable;

    // $user->subscriptions()          -> MorphMany
    // $user->activeSubscription()     -> MorphOne (trialing/active/past_due)
    // $user->subscribed('pro')        -> bool
    // $user->subscribeTo($plan)       -> Subscription
}
```

## Konfigurasi

```php
// config/moe-subscription.php
return [
    'currency' => env('SUBSCRIPTION_CURRENCY', 'IDR'),
    'trial' => ['enabled' => true, 'days' => 14],
    'grace' => ['days' => 3],
    'billing' => ['auto_invoice' => true, 'invoice_prefix' => 'SUB'],
    'metered' => ['enabled' => true, 'reset_monthly' => true],
];
```

## Testing

```bash
composer test
```

## Lisensi

MIT Â© MOE (MindOfEmanizer)
