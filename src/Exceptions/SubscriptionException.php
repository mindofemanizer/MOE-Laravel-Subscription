<?php

declare(strict_types=1);

namespace Moe\Subscription\Exceptions;

use RuntimeException;

class SubscriptionException extends RuntimeException
{
    public static function alreadySubscribed(): self
    {
        return new self('This entity already has an active subscription.');
    }

    public static function notCancelled(): self
    {
        return new self('Cannot resume a subscription that is not cancelled.');
    }

    public static function featureExhausted(string $feature): self
    {
        return new self("Feature limit reached for [{$feature}].");
    }
}
