<?php

declare(strict_types=1);

namespace App\Parser;

use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('app.invoice_parser')]
interface InvoiceParserInterface
{
    public function supports(string $filePath): bool;

    /** @return InvoiceData[] */
    public function parse(string $filePath): array;
}
