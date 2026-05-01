<?php

namespace App\Handlers\API\Post;

use App\Dto\PaginationDto;
use App\Dto\PostSearchDto;
use App\Handlers\BaseHandler;
use App\Services\CredentialService;
use App\Services\PostService;

final class PostListMyHandleAPI extends BaseHandler
{
    public function __construct(
        private PostService       $posts,
        private CredentialService $credential,
    ) {}

    public function handle(PostSearchDto $dto): PaginationDto
    {
        return $this->posts->search(new PostSearchDto(
            q:       $dto->q,
            authorId: $this->credential->GetIdOrFail(),
            sort:    $dto->sort,
            page:    $dto->page,
            perPage: $dto->perPage,
        ));
    }
}
