<?php

namespace App\Services;

use App\Contracts\IMigrationTool;
use Illuminate\Database\Capsule\Manager;
use Illuminate\Database\Migrations\DatabaseMigrationRepository;
use Illuminate\Database\Migrations\MigrationCreator;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Filesystem\Filesystem;

final class MigrationTool
{
    public function __construct(
        private Manager $capsule,
    ) {}

    private function init(): Migrator
    {
        $connection = $this->capsule->getDatabaseManager();

        $repository = new DatabaseMigrationRepository($connection, 'migrations');

        if (!$repository->repositoryExists())
            $repository->createRepository();

        return new Migrator($repository, $connection, new Filesystem());
    }

    public function run(string $path): void
    {
        $this->init()->run([$path]);
    }

    public function rollback(string $path): void
    {
        $this->init()->rollback([$path]);
    }

    public function create(string $name, string $path): void
    {
        $creator = new MigrationCreator(new Filesystem(), __DIR__ . '/../../vendor/laravel/framework/src/Illuminate/Database/Migrations/stubs');

        $table  = null;
        $create = false;

        if (preg_match('/create_(\w+)_table/', $name, $matches)) {
            $table  = $matches[1];
            $create = true;
        }

        $file = $creator->create($name, $path, $table, $create);

        echo "\n  \033[32mCreated:\033[0m {$file}\n\n";
    }
}
