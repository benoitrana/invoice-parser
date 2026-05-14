<?php

declare(strict_types=1);

namespace App\Parser;

use App\DTO\InvoiceDTO;

class JsonInvoiceParser implements InvoiceParserInterface
{
    public function supports(string $filePath): bool
    {
        return pathinfo($filePath, PATHINFO_EXTENSION) === 'json';
    }

    public function parse(string $filePath): array
    {
        $rows = json_decode(file_get_contents($filePath), true, flags: JSON_THROW_ON_ERROR);

        return array_map(
            fn(array $row) => new InvoiceDTO(
                name: $row['nom'],
                amount: (float) $row['montant'],
                currency: $row['devise'],
                date: $row['date'],
            ),
            $rows
        );
    }
}
