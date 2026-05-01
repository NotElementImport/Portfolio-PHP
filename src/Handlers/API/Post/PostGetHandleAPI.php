<?php

namespace App\Handlers\API\Post;

use App\Handlers\BaseHandler;
use App\Models\PostModel;
use App\Services\PostService;

final class PostGetHandleAPI extends BaseHandler
{
    public function __construct(
        private PostService $posts,
    ) {}

    public function handle(int $id): PostModel
    {
        return $this->posts->getById($id, withAuthor: true);
    }
}
