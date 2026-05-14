<?php

declare(strict_types=1);

namespace App\Parser;

use App\DTO\InvoiceDTO;

class JsonInvoiceParser implements InvoiceParserInterface
{
    private const JSON_EXTENSION = 'json';
    public function supports(string $filePath): bool
    {
        return pathinfo($filePath, PATHINFO_EXTENSION) === self::JSON_EXTENSION;
    }

    public function parse(string $filePath): array
    {
        try {
            $rows = json_decode(file_get_contents($filePath), true, flags: JSON_THROW_ON_ERROR);
        } catch (\Throwable $e) {
            throw new \RuntimeException(sprintf('Cannot parse JSON file "%s": %s', $filePath, $e->getMessage()), previous: $e);
        }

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
