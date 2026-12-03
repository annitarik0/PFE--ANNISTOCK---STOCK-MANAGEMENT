<?php

namespace App\Exceptions;

use RuntimeException;

/** Thrown when an order status change is not allowed. Safe to display. */
class InvalidStatusTransitionException extends RuntimeException
{
    public static function between(string $from, string $to): self
    {
        return new self("An order cannot move from {$from} to {$to}.");
    }
}
