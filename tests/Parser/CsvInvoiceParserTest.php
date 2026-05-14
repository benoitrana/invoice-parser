<?php

declare(strict_types=1);

namespace App\Tests\Parser;

use App\DTO\InvoiceDTO;
use App\Parser\CsvInvoiceParser;
use PHPUnit\Framework\TestCase;

class CsvInvoiceParserTest extends TestCase
{
    private CsvInvoiceParser $parser;

    protected function setUp(): void
    {
        $this->parser = new CsvInvoiceParser();
    }

    public function testSupportsCsvFile(): void
    {
        $this->assertTrue($this->parser->supports('invoices.csv'));
    }

    public function testDoesNotSupportOtherExtensions(): void
    {
        $this->assertFalse($this->parser->supports('invoices.json'));
        $this->assertFalse($this->parser->supports('invoices.xml'));
    }

    public function testParseReturnsInvoiceDTOs(): void
    {
        $invoices = $this->parser->parse('data/invoices.csv');

        $this->assertCount(10, $invoices);
        $this->assertContainsOnlyInstancesOf(InvoiceDTO::class, $invoices);
        $this->assertSame('Frank Green', $invoices[0]->name);
        $this->assertSame(670.43, $invoices[0]->amount);
        $this->assertSame('EUR', $invoices[0]->currency);
    }

    public function testParseThrowsRuntimeExceptionOnInvalidFile(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->parser->parse('non_existent.csv');
    }
}
