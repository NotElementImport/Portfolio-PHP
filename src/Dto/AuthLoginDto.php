<?php

namespace App\Dto;

final class AuthLoginDto
{
    public function __construct(
        public readonly string $username,
        public readonly string $password,
    ) {}
}
