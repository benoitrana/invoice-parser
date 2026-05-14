<?php

declare(strict_types=1);


namespace App\Command;

use App\Service\InvoiceParserContext;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:parse')]
class ParseInvoicesCommand extends Command
{
    public function __construct(private readonly InvoiceParserContext $parserContext)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->parserContext->parse('data/invoices.json');
        $this->parserContext->parse('data/invoices.csv');

        return Command::SUCCESS;
    }
}
