<?php

declare(strict_types=1);

namespace App\Parser;

use App\DTO\InvoiceDTO;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('app.invoice_parser')]
interface InvoiceParserInterface
{
    public function supports(string $filePath): bool;

    /** @return InvoiceDTO[] */
    public function parse(string $filePath): array;
}
