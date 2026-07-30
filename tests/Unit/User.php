<?php

namespace MOE\Subscription\Tests\Unit;

use Illuminate\Database\Eloquent\Model;
use MOE\Subscription\Traits\Subscribable;

class User extends Model
{
    use Subscribable;

    protected $fillable = ['name', 'email'];
    public $timestamps = false;
}
