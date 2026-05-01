<?php

namespace App\Dto;

final class AuthRefreshDto
{
    public function __construct(
        public readonly string $refresh_token,
    ) {}
}
