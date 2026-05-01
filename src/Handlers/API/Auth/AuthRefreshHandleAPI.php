<?php

namespace App\Handlers\API\Auth;

use App\Dto\AuthRefreshDto;
use App\Handlers\BaseHandler;
use App\Services\AuthService;

final class AuthRefreshHandleAPI extends BaseHandler
{
    public function __construct(
        private AuthService $auth,
    ) {}

    /** @return array{access_token: string} */
    public function handle(AuthRefreshDto $dto): array
    {
        return [
            'access_token' => $this->auth->refresh($dto->refresh_token),
        ];
    }
}
