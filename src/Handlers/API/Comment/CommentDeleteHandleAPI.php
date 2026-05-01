<?php

namespace App\Handlers\API\Comment;

use App\Handlers\BaseHandler;
use App\Services\CommentService;
use App\Services\CredentialService;

final class CommentDeleteHandleAPI extends BaseHandler
{
    public function __construct(
        private CommentService    $comments,
        private CredentialService $credential,
    ) {}

    public function handle(int $id): void
    {
        $this->comments->delete($id, $this->credential->GetIdOrFail());
    }
}
