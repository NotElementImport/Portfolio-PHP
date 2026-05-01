<?php

use App\Services\CredentialService;
use App\Services\JwtService;
use Illuminate\Container\Container;

return function (Container $container) {
    $container->singleton(JwtService::class, fn() =>
        new JwtService($_ENV['JWT_SECRET'] ?? 'secret')
    );

    $container->singleton(CredentialService::class);
};
