<?php

namespace App\Handlers\API\Comment;

use App\Handlers\BaseHandler;
use App\Services\CommentService;
use Illuminate\Database\Eloquent\Collection;

final class CommentListHandleAPI extends BaseHandler
{
    public function __construct(
        private CommentService $comments,
    ) {}

    public function handle(int $id): Collection
    {
        return $this->comments->getByPost($id);
    }
}
