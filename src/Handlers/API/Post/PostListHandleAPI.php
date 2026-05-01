<?php

namespace App\Handlers\API\Post;

use App\Dto\PaginationDto;
use App\Dto\PostSearchDto;
use App\Handlers\BaseHandler;
use App\Services\PostService;

final class PostListHandleAPI extends BaseHandler
{
    public function __construct(
        private PostService $posts,
    ) {}

    public function handle(PostSearchDto $dto): PaginationDto
    {
        return $this->posts->search($dto);
    }
}
