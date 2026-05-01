<?php

namespace App\Handlers\Console;

use App\Services\MigrationTool;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

final class MakeMigrationCommand extends Command
{
    public function __construct(private MigrationTool $tool)
    {
        parent::__construct('make:migration');
    }

    protected function configure(): void
    {
        $this->setDescription('Create a new migration file');
        $this->addArgument('name', InputArgument::REQUIRED, 'Migration name (e.g. create_users_table)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->tool->create(
            $input->getArgument('name'),
            __DIR__ . '/../../Migrations'
        );
        return Command::SUCCESS;
    }
}
