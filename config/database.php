<?php

use Illuminate\Container\Container;
use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Facade;

return function(Container $container) {
    Facade::setFacadeApplication($container);

    $capsule = new Capsule();

    $capsule->addConnection([
        'driver'    => $_ENV['DB_DRIVER']   ?? 'mysql',
        'host'      => $_ENV['DB_HOST']     ?? '127.0.0.1',
        'port'      => $_ENV['DB_PORT']     ?? '3306',
        'database'  => $_ENV['DB_DATABASE'] ?? 'slim_demo',
        'username'  => $_ENV['DB_USERNAME'] ?? 'root',
        'password'  => $_ENV['DB_PASSWORD'] ?? '',
        'charset'   => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix'    => '',
    ]);

    $capsule->setEventDispatcher(new Dispatcher($container));
    $capsule->setAsGlobal();
    $capsule->bootEloquent();

    $container->instance('db', $capsule->getDatabaseManager());
    $container->bind('db.schema', fn() => $capsule->schema());
    $container->instance(Capsule::class, $capsule);
};
