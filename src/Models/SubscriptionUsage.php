<?php

declare(strict_types=1);

namespace Moe\Subscription\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionUsage extends Model
{
    protected $fillable = [
        'subscription_id',
        'feature_key',
        'used',
        'limit',
        'period_start',
        'period_end',
    ];

    protected $casts = [
        'used' => 'float',
        'limit' => 'float',
        'period_start' => 'datetime',
        'period_end' => 'datetime',
    ];

    protected $table = 'subscription_usage';

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function isExhausted(): bool
    {
        return $this->limit && $this->used >= $this->limit;
    }

    public function remaining(): float
    {
        return max(0, ($this->limit ?? 0) - $this->used);
    }

    public function scopeCurrentPeriod($query)
    {
        return $query->where('period_start', '<=', Carbon::now())
            ->where('period_end', '>=', Carbon::now());
    }
}
