<?php

namespace App\Handlers\API\Auth;

use App\Dto\AuthLoginDto;
use App\Handlers\BaseHandler;
use App\Services\AuthService;

final class AuthLoginHandleAPI extends BaseHandler
{
    public function __construct(
        private AuthService $auth,
    ) {}

    /** @return array{access_token: string, refresh_token: string} */
    public function handle(AuthLoginDto $dto): array
    {
        return $this->auth->login($dto->username, $dto->password);
    }
}
