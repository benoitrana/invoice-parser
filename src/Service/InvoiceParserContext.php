<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Invoice;
use App\Parser\InvoiceParserInterface;
use Doctrine\ORM\EntityManagerInterface;
use RuntimeException;

class InvoiceParserContext
{
    /** @param iterable<InvoiceParserInterface> $parsers */
    public function __construct(
        private readonly iterable $parsers,
        private readonly EntityManagerInterface $em,
    ) {
    }

    public function parse(string $filePath): void
    {
        $parser = $this->resolveParser($filePath);

        foreach ($parser->parse($filePath) as $invoiceData) {
            $invoice = new Invoice();
            $invoice->name = $invoiceData->name;
            $invoice->amount = $invoiceData->amount;
            $invoice->currency = $invoiceData->currency;

            $this->em->persist($invoice);
        }

        $this->em->flush();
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
