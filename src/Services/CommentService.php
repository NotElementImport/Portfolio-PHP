<?php

namespace App\Services;

use App\Models\CommentModel;
use App\Repository\CommentRepository;
use DomainException;
use Illuminate\Cache\Repository as Cache;
use Illuminate\Database\Eloquent\Collection;

final class CommentService
{
    private const TTL = 300;

    public function __construct(
        private CommentRepository $repository,
        private PostService       $posts,
        private Cache             $cache,
    ) {}

    /**
     * Returns a comment by ID or throws if not found.
     *
     * @throws DomainException
     */
    public function getById(int $id): CommentModel
    {
        return $this->repository->findById($id)
            ?? throw new DomainException("Comment #{$id} not found");
    }

    /**
     * Returns top-level comments for a post with nested replies, cached.
     *
     * @return Collection<int, CommentModel>
     */
    public function getByPost(int $postId): Collection
    {
        $this->posts->getById($postId);

        return $this->cache->remember("comments:post:{$postId}", self::TTL, fn() =>
            $this->repository->findByPost($postId)
        );
    }

    /**
     * Returns all comments by the given author, cached.
     *
     * @return Collection<int, CommentModel>
     */
    public function getByAuthor(int $authorId): Collection
    {
        return $this->cache->remember("comments:author:{$authorId}", self::TTL, fn() =>
            $this->repository->findByAuthor($authorId)
        );
    }

    /**
     * Creates a comment on a post, optionally as a reply.
     * Invalidates post comments cache.
     *
     * @throws DomainException if post or parent comment not found
     */
    public function create(int $postId, int $authorId, string $content, ?int $parentId = null): CommentModel
    {
        $this->posts->getById($postId);

        if ($parentId !== null) {
            $parent = $this->getById($parentId);

            if ($parent->post_id !== $postId)
                throw new DomainException('Parent comment does not belong to this post');
        }

        $comment = $this->repository->create($postId, $authorId, $content, $parentId);

        $this->invalidatePost($postId);
        $this->invalidateAuthor($authorId);

        return $comment;
    }

    /**
     * Updates comment content, throws if not owned by user.
     *
     * @throws DomainException
     */
    public function update(int $id, int $userId, string $content): bool
    {
        $comment = $this->getById($id);

        if ($comment->author_id !== $userId)
            throw new DomainException('You are not the author of this comment');

        $result = $this->repository->update($id, $content);

        if ($result) {
            $this->invalidatePost($comment->post_id);
            $this->invalidateAuthor($userId);
        }

        return $result;
    }

    /**
     * Soft-deletes a comment, throws if not owned by user.
     *
     * @throws DomainException
     */
    public function delete(int $id, int $userId): bool
    {
        $comment = $this->getById($id);

        if ($comment->author_id !== $userId)
            throw new DomainException('You are not the author of this comment');

        $result = $this->repository->delete($id);

        if ($result) {
            $this->invalidatePost($comment->post_id);
            $this->invalidateAuthor($userId);
        }

        return $result;
    }

    private function invalidatePost(int $postId): void
    {
        $this->cache->forget("comments:post:{$postId}");
    }

    private function invalidateAuthor(int $authorId): void
    {
        $this->cache->forget("comments:author:{$authorId}");
    }
}
