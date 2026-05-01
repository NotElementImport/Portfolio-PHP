<?php

namespace App\Dto;

final class PostCreateDto
{
    public function __construct(
        public readonly string $title,
        public readonly string $content,
        public readonly bool   $active = false,
    ) {}
}
