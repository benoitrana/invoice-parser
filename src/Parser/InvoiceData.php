<?php

declare(strict_types=1);

namespace App\Parser;

final class InvoiceData
{
    public function __construct(
        public readonly string $name,
        public readonly float $amount,
        public readonly string $currency,
        public readonly string $date,
    ) {
    }
}
