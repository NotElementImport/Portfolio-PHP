<?php

namespace App\Handlers\API\Comment;

use App\Handlers\BaseHandler;
use App\Services\CommentService;
use App\Services\CredentialService;
use Illuminate\Database\Eloquent\Collection;

final class CommentListMyHandleAPI extends BaseHandler
{
    public function __construct(
        private CommentService    $comments,
        private CredentialService $credential,
    ) {}

    public function handle(): Collection
    {
        return $this->comments->getByAuthor($this->credential->GetIdOrFail());
    }
}
