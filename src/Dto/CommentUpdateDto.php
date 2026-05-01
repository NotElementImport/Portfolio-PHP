<?php

namespace App\Dto;

final class CommentUpdateDto
{
    public function __construct(
        public readonly string $content,
    ) {}
}
