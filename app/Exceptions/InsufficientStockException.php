<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when an order asks for more units than are in stock.
 * The message is written for end users and is safe to display.
 */
class InsufficientStockException extends RuntimeException
{
    public static function for(string $productName, int $available): self
    {
        return new self("Not enough stock for {$productName}. Available: {$available}.");
    }
}
