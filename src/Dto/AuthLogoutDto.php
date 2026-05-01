<?php

namespace App\Dto;

final class AuthLogoutDto
{
    public function __construct(
        public readonly string $refresh_token,
    ) {}
}
