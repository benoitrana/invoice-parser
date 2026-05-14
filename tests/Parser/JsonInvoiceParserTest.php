<?php

declare(strict_types=1);

namespace App\Tests\Parser;

use App\DTO\InvoiceDTO;
use App\Parser\JsonInvoiceParser;
use PHPUnit\Framework\TestCase;

class JsonInvoiceParserTest extends TestCase
{
    private JsonInvoiceParser $parser;

    protected function setUp(): void
    {
        $this->parser = new JsonInvoiceParser();
    }

    public function testSupportsJsonFile(): void
    {
        $this->assertTrue($this->parser->supports('invoices.json'));
    }

    public function testDoesNotSupportOtherExtensions(): void
    {
        $this->assertFalse($this->parser->supports('invoices.csv'));
        $this->assertFalse($this->parser->supports('invoices.xml'));
    }

    public function testParseReturnsInvoiceDTOs(): void
    {
        $invoices = $this->parser->parse('data/invoices.json');

        $this->assertCount(10, $invoices);
        $this->assertContainsOnlyInstancesOf(InvoiceDTO::class, $invoices);
        $this->assertSame('Frank Green', $invoices[0]->name);
        $this->assertSame(670.43, $invoices[0]->amount);
        $this->assertSame('EUR', $invoices[0]->currency);
    }

    public function testParseThrowsRuntimeExceptionOnInvalidFile(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->parser->parse('non_existent.json');
    }
}
