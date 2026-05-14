<?php

declare(strict_types=1);

namespace App\Parser;

use App\DTO\InvoiceDTO;

class CsvInvoiceParser implements InvoiceParserInterface
{
    public function supports(string $filePath): bool
    {
        return pathinfo($filePath, PATHINFO_EXTENSION) === 'csv';
    }

    public function parse(string $filePath): array
    {
        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        return array_map(
            function (string $line): InvoiceDTO {
                $columns = str_getcsv($line, "\t");

                return new InvoiceDTO(
                    name: $columns[2],
                    amount: (float) $columns[0],
                    currency: $columns[1],
                    date: $columns[3],
                );
            },
            $lines
        );
    }
}
