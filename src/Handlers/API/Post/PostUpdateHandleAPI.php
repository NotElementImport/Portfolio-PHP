<?php

namespace App\Handlers\API\Post;

use App\Dto\PostUpdateDto;
use App\Handlers\BaseHandler;
use App\Models\PostModel;
use App\Services\CredentialService;
use App\Services\PostService;
use DomainException;

final class PostUpdateHandleAPI extends BaseHandler
{
    public function __construct(
        private PostService       $posts,
        private CredentialService $credential,
    ) {}

    public function handle(int $id, PostUpdateDto $dto): PostModel
    {
        $post = $this->posts->getById($id);

        if ($post->author_id !== $this->credential->GetIdOrFail())
            throw new DomainException('You are not the author of this post');

        $this->posts->update($id, array_filter([
            'title'   => $dto->title,
            'content' => $dto->content,
            'active'  => $dto->active,
        ], fn($v) => $v !== null));

        return $this->posts->getById($id);
    }
}
