<?php

declare(strict_types=1);

namespace Moe\Subscription\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    protected $fillable = [
        'subscribable_type',
        'subscribable_id',
        'plan_id',
        'tenant_id',
        'status',
        'trial_ends_at',
        'starts_at',
        'ends_at',
        'cancelled_at',
        'grace_ends_at',
        'next_billing_at',
        'last_billing_at',
        'metadata',
    ];

    protected $casts = [
        'trial_ends_at' => 'datetime',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'grace_ends_at' => 'datetime',
        'next_billing_at' => 'datetime',
        'last_billing_at' => 'datetime',
        'metadata' => 'array',
    ];

    protected $table = 'subscriptions';

    /** @return BelongsTo<Plan, $this> */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function usage(): HasMany
    {
        return $this->hasMany(SubscriptionUsage::class, 'subscription_id');
    }

    public function isActive(): bool { return $this->status === 'active'; }
    public function isTrialing(): bool { return $this->status === 'trialing'; }
    public function isPastDue(): bool { return $this->status === 'past_due'; }
    public function isCancelled(): bool { return $this->status === 'cancelled'; }
    public function isExpired(): bool { return $this->status === 'expired'; }

    public function onTrial(): bool
    {
        return $this->trial_ends_at && Carbon::now()->lt($this->trial_ends_at);
    }

    public function onGrace(): bool
    {
        return $this->grace_ends_at && Carbon::now()->lt($this->grace_ends_at);
    }

    public function hasExpired(): bool
    {
        return $this->ends_at && Carbon::now()->gte($this->ends_at);
    }
}
