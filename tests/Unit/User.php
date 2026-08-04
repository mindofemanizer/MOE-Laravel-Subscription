<?php

namespace Moe\Subscription\Tests\Unit;

use Illuminate\Database\Eloquent\Model;
use Moe\Subscription\Traits\Subscribable;

class User extends Model
{
    use Subscribable;

    protected $fillable = ['name', 'email'];
    public $timestamps = false;
}
