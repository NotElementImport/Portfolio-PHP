<?php

namespace App\Dto;

final class PostUpdateDto
{
    public function __construct(
        public readonly ?string $title   = null,
        public readonly ?string $content = null,
        public readonly ?bool   $active  = null,
    ) {}
}
