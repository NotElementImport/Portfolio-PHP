<?php

namespace App\Handlers\Console;

use App\Services\MigrationTool;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

final class MigrateRollbackCommand extends Command
{
    public function __construct(private MigrationTool $tool)
    {
        parent::__construct('migrate:rollback');
    }

    protected function configure(): void
    {
        $this->setDescription('Rollback the last migration batch');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->tool->rollback(__DIR__ . '/../../Migrations');
        $output->writeln('<info>Done</info>');
        return Command::SUCCESS;
    }
}
