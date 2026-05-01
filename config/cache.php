<?php

use Illuminate\Cache\CacheManager;
use Illuminate\Cache\Repository;
use Illuminate\Config\Repository as Config;
use Illuminate\Container\Container;
use Illuminate\Redis\RedisManager;

return function(Container $container) {
    $redisConfig = [
        'default' => [
            'host'     => $_ENV['REDIS_HOST']     ?? '127.0.0.1',
            'port'     => (int) ($_ENV['REDIS_PORT']     ?? 6379),
            'password' => $_ENV['REDIS_PASSWORD'] ?: null,
            'database' => (int) ($_ENV['REDIS_CACHE_DB'] ?? 1),
        ],
    ];

    $container->instance('config', new Config([
        'cache' => [
            'default' => 'redis',
            'stores'  => [
                'redis' => [
                    'driver'     => 'redis',
                    'connection' => 'default',
                ],
            ],
        ],
        'database' => [
            'redis' => $redisConfig,
        ],
    ]));

    $redis = new RedisManager($container, 'phpredis', $redisConfig);
    $container->instance('redis', $redis);

    $manager = new CacheManager($container);

    $container->instance(CacheManager::class, $manager);
    $container->bind(Repository::class, fn() => $manager->driver());
};
