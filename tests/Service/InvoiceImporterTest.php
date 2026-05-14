<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\DTO\InvoiceDTO;
use App\Entity\Invoice;
use App\Factory\InvoiceFactory;
use App\Parser\InvoiceParserInterface;
use App\Service\InvoiceImporter;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

class InvoiceImporterTest extends TestCase
{
    private EntityManagerInterface $em;
    private LoggerInterface $logger;
    private InvoiceFactory $factory;

    protected function setUp(): void
    {
        $this->em = $this->createMock(EntityManagerInterface::class);
        $this->logger = $this->createMock(LoggerInterface::class);
        $this->factory = $this->createMock(InvoiceFactory::class);
    }

    public function testImportPersistsInvoices(): void
    {
        $dto = new InvoiceDTO('John Doe', 100.0, 'EUR', '2025-01-01');
        $invoice = new Invoice();

        $parser = $this->createMock(InvoiceParserInterface::class);
        $parser->method('supports')->willReturn(true);
        $parser->method('parse')->willReturn([$dto]);

        $this->factory->expects($this->once())->method('createFromDTO')->with($dto)->willReturn($invoice);
        $this->em->expects($this->once())->method('persist')->with($invoice);
        $this->em->expects($this->once())->method('flush');

        $importer = new InvoiceImporter([$parser], $this->em, $this->logger, $this->factory);
        $importer->import('invoices.json');
    }

    public function testImportThrowsWhenNoParserFound(): void
    {
        $parser = $this->createMock(InvoiceParserInterface::class);
        $parser->method('supports')->willReturn(false);

        $importer = new InvoiceImporter([$parser], $this->em, $this->logger, $this->factory);

        $this->expectException(\RuntimeException::class);
        $importer->import('invoices.xml');
    }

    public function testImportLogsErrorAndContinuesOnLineFailure(): void
    {
        $dto1 = new InvoiceDTO('John Doe', 100.0, 'EUR', '2025-01-01');
        $dto2 = new InvoiceDTO('Jane Smith', 200.0, 'USD', '2025-01-01');
        $invoice = new Invoice();

        $parser = $this->createMock(InvoiceParserInterface::class);
        $parser->method('supports')->willReturn(true);
        $parser->method('parse')->willReturn([$dto1, $dto2]);

        $this->factory->expects($this->exactly(2))
            ->method('createFromDTO')
            ->will($this->onConsecutiveCalls(
                $this->throwException(new \RuntimeException('Mapping error')),
                $invoice,
            ));

        $this->logger->expects($this->once())->method('error');
        $this->em->expects($this->once())->method('persist')->with($invoice);

        $importer = new InvoiceImporter([$parser], $this->em, $this->logger, $this->factory);
        $importer->import('invoices.json');
    }
}
