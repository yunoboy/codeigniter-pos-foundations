<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when a sale cannot be recorded, for example when the quantity is more than the stock left.
 * The message is safe to show to the staff member.
 */
class SaleRejectedException extends RuntimeException
{
}
