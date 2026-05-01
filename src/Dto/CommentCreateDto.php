<?php

namespace App\Dto;

final class CommentCreateDto
{
    public function __construct(
        public readonly string $content,
        public readonly ?int   $parent_id = null,
    ) {}
}
