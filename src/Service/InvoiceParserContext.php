<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Invoice;
use App\Parser\InvoiceParserInterface;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use RuntimeException;

class InvoiceParserContext
{
    /** @param iterable<InvoiceParserInterface> $parsers */
    public function __construct(
        private readonly iterable $parsers,
        private readonly EntityManagerInterface $em,
        private readonly LoggerInterface $logger,
    ) {
    }

    private const BATCH_SIZE = 100;

    public function parse(string $filePath): void
    {
        $parser = $this->resolveParser($filePath);

        foreach ($parser->parse($filePath) as $index => $invoiceData) {
            try {
                $invoice = new Invoice();
                $invoice->name = $invoiceData->name;
                $invoice->amount = $invoiceData->amount;
                $invoice->currency = $invoiceData->currency;

                $this->em->persist($invoice);

                if (($index + 1) % self::BATCH_SIZE === 0) {
                    $this->em->flush();
                    $this->em->clear();
                }
            } catch (\Throwable $e) {
                $this->logger->error(sprintf(
                    'Failed to process invoice at line %d: %s',
                    $index + 1,
                    $e->getMessage()
                ));
            }
        }

        $this->em->flush();
        $this->em->clear();
    }

    private function resolveParser(string $filePath): InvoiceParserInterface
    {
        foreach ($this->parsers as $parser) {
            if ($parser->supports($filePath)) {
                return $parser;
            }
        }

        throw new RuntimeException(sprintf('No parser supports file "%s".', $filePath));
    }
}
