<?php

namespace App\Dto;

/**
 * Search Data Transfer Object for Post Search
 * 
 * @property string|null $q Search in title or content
 * @property string|null $authorId Search by author
 * @property string|null $sort Sort posts, using "-slug", "slug"
 */
final class PostSearchDto {
    public function __construct(
        public readonly ?string $q = null,
        public readonly ?int $authorId = null,
        public readonly bool $my = false,
        public readonly ?string $sort = null,
        public readonly int $page = 1,
        public readonly int $perPage = 20,
    ) {}
}