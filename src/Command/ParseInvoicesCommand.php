<?php

declare(strict_types=1);


namespace App\Command;

use App\Service\InvoiceParserContext;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Logger\ConsoleLogger;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:parse')]
class ParseInvoicesCommand extends Command
{
    private const FILES = [
        'data/invoices.json',
        'data/invoices.csv',
    ];

    public function __construct(private readonly InvoiceParserContext $parserContext)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        foreach (self::FILES as $filePath) {
            $io->info(sprintf('Processing file: %s', $filePath));
            $this->parserContext->parse($filePath);
            $io->success(sprintf('File %s processed successfully.', $filePath));
        }

        return Command::SUCCESS;
    }
}
