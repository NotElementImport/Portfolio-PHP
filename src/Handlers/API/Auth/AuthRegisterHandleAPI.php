<?php

namespace App\Handlers\API\Auth;

use App\Dto\AuthLoginDto;
use App\Handlers\BaseHandler;
use App\Models\UserModel;
use App\Services\AuthService;
use App\Services\UserService;

final class AuthRegisterHandleAPI extends BaseHandler
{
    public function __construct(
        private UserService $users,
        private AuthService $auth,
    ) {}

    /** @return array{access_token: string, refresh_token: string} */
    public function handle(AuthLoginDto $dto): array
    {
        $this->users->register($dto->username, $dto->password);

        return $this->auth->login($dto->username, $dto->password);
    }
}
