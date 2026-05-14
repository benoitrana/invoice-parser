<?php

declare(strict_types=1);

namespace App\Tests\Factory;

use App\DTO\InvoiceDTO;
use App\Entity\Invoice;
use App\Factory\InvoiceFactory;
use PHPUnit\Framework\TestCase;

class InvoiceFactoryTest extends TestCase
{
    public function testCreateFromDTOMapsFieldsCorrectly(): void
    {
        $dto = new InvoiceDTO(
            name: 'John Doe',
            amount: 150.50,
            currency: 'EUR',
            date: '2025-01-01',
        );

        $invoice = (new InvoiceFactory())->createFromDTO($dto);

        $this->assertInstanceOf(Invoice::class, $invoice);
        $this->assertSame('John Doe', $invoice->name);
        $this->assertSame(150.50, $invoice->amount);
        $this->assertSame('EUR', $invoice->currency);
    }
}
