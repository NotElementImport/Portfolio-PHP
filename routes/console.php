<?php

use Illuminate\Container\Container;
use Symfony\Component\Console\Application;

use App\Handlers\Console\MakeMigrationCommand;
use App\Handlers\Console\MigrateCommand;
use App\Handlers\Console\MigrateRollbackCommand;

return function(Application $app, Container $di) {
    // Migrations:
    $app->addCommands([
        $di->get(MigrateCommand::class),
        $di->get(MakeMigrationCommand::class),
        $di->get(MigrateRollbackCommand::class),
    ]);
};