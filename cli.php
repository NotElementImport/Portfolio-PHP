#!/usr/bin/env php
<?php

declare(strict_types=1);

use App\AppContainer;
use Dotenv\Dotenv;
use Symfony\Component\Console\Application;

require __DIR__."/vendor/autoload.php";

// Setup Env:
Dotenv::createImmutable(__DIR__)->load();

// DI Container:
$container = new AppContainer();

// Apply config:
call_user_func(require __DIR__."/config/database.php", $container);
call_user_func(require __DIR__."/config/cache.php", $container);
call_user_func(require __DIR__."/config/container.php", $container);

// CLI app:
$cli = new Application($_ENV['APP_NAME'] ?? 'Demo App', '1.0.0');

// Apply routes:
call_user_func(require __DIR__."/routes/console.php", $cli, $container);

// Run:
$cli->run();
