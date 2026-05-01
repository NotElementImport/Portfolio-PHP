<?php

namespace App\Handlers\API\Comment;

use App\Dto\CommentUpdateDto;
use App\Handlers\BaseHandler;
use App\Models\CommentModel;
use App\Services\CommentService;
use App\Services\CredentialService;

final class CommentUpdateHandleAPI extends BaseHandler
{
    public function __construct(
        private CommentService    $comments,
        private CredentialService $credential,
    ) {}

    public function handle(int $id, CommentUpdateDto $dto): CommentModel
    {
        $this->comments->update($id, $this->credential->GetIdOrFail(), $dto->content);

        return $this->comments->getById($id);
    }
}
