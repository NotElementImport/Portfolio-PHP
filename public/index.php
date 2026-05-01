<?php

declare(strict_types=1);

use App\AppContainer;
use App\Handlers\Middleware\CorsMiddleware;
use Slim\Factory\AppFactory;
use Dotenv\Dotenv;

require __DIR__."/../vendor/autoload.php";

// Setup Env:
Dotenv::createImmutable(__DIR__."/..")->load();

// DI Container:
$container = new AppContainer();

// Apply config:
call_user_func(require __DIR__."/../config/database.php", $container);
call_user_func(require __DIR__."/../config/cache.php", $container);
call_user_func(require __DIR__."/../config/container.php", $container);

// Slim App:
$app = AppFactory::createFromContainer($container);

$app->addBodyParsingMiddleware();
$app->addErrorMiddleware(true, true, true);
$app->add(CorsMiddleware::class);

call_user_func(require __DIR__."/../routes/api.php", $app);

// Run request:
$app->run();
