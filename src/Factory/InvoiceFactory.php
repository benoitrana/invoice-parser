<?php

declare(strict_types=1);

namespace App\Factory;

use App\DTO\InvoiceDTO;
use App\Entity\Invoice;

class InvoiceFactory
{
    public function createFromDTO(InvoiceDTO $dto): Invoice
    {
        $invoice = new Invoice();
        $invoice->name = $dto->name;
        $invoice->amount = $dto->amount;
        $invoice->currency = $dto->currency;

        return $invoice;
    }
}
