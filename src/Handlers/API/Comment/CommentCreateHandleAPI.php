<?php

namespace App\Handlers\API\Comment;

use App\Dto\CommentCreateDto;
use App\Handlers\BaseHandler;
use App\Models\CommentModel;
use App\Services\CommentService;
use App\Services\CredentialService;

final class CommentCreateHandleAPI extends BaseHandler
{
    public function __construct(
        private CommentService    $comments,
        private CredentialService $credential,
    ) {}

    public function handle(int $id, CommentCreateDto $dto): CommentModel
    {
        return $this->comments->create(
            postId:   $id,
            authorId: $this->credential->GetIdOrFail(),
            content:  $dto->content,
            parentId: $dto->parent_id,
        );
    }
}
