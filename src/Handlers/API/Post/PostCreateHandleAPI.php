<?php

namespace App\Handlers\API\Post;

use App\Dto\PostCreateDto;
use App\Handlers\BaseHandler;
use App\Models\PostModel;
use App\Services\CredentialService;
use App\Services\PostService;

final class PostCreateHandleAPI extends BaseHandler
{
    public function __construct(
        private PostService       $posts,
        private CredentialService $credential,
    ) {}

    public function handle(PostCreateDto $dto): PostModel
    {
        return $this->posts->create([
            'title'     => $dto->title,
            'content'   => $dto->content,
            'active'    => $dto->active,
            'author_id' => $this->credential->GetIdOrFail(),
        ]);
    }
}
