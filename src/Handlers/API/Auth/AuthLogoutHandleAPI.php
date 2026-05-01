<?php

namespace App\Handlers\API\Auth;

use App\Dto\AuthLogoutDto;
use App\Handlers\BaseHandler;
use App\Services\AuthService;

final class AuthLogoutHandleAPI extends BaseHandler
{
    public function __construct(
        private AuthService $auth,
    ) {}

    public function handle(string $authorization, AuthLogoutDto $dto): void
    {
        $this->auth->logout(substr($authorization, 7), $dto->refresh_token);
    }
}
