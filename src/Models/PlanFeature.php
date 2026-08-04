<?php

declare(strict_types=1);

namespace Moe\Subscription\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlanFeature extends Model
{
    protected $fillable = [
        'plan_id',
        'key',
        'name',
        'value',
        'is_limited',
        'limit_value',
        'sort_order',
    ];

    protected $casts = [
        'is_limited' => 'boolean',
        'limit_value' => 'float',
        'sort_order' => 'integer',
    ];

    protected $table = 'subscription_plan_features';

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }
}
