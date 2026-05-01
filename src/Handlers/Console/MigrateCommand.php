<?php

namespace App\Handlers\Console;

use App\Services\MigrationTool;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

final class MigrateCommand extends Command
{
    protected static string $defaultName = 'migrate';

    public function __construct(private MigrationTool $tool)
    {
        parent::__construct('migrate');
    }

    protected function configure(): void
    {
        $this->setDescription('Run pending migrations');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->tool->run(__DIR__ . '/../../Migrations');
        $output->writeln('<info>Done</info>');
        return Command::SUCCESS;
    }
}
