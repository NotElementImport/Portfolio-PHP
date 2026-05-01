<?php

namespace App\Handlers\API\Post;

use App\Handlers\BaseHandler;
use App\Services\CredentialService;
use App\Services\PostService;
use DomainException;

final class PostDeleteHandleAPI extends BaseHandler
{
    public function __construct(
        private PostService       $posts,
        private CredentialService $credential,
    ) {}

    public function handle(int $id): void
    {
        $post = $this->posts->getById($id);

        if ($post->author_id !== $this->credential->GetIdOrFail())
            throw new DomainException('You are not the author of this post');

        $this->posts->delete($id);
    }
}
