<?php

namespace App\Dto;

final class CredentialDto
{
    public function __construct(
        public readonly int $userId,
    ) {}
}
