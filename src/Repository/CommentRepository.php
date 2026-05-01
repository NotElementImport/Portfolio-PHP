<?php

namespace App\Repository;

use App\Models\CommentModel;
use Illuminate\Database\Eloquent\Collection;

final class CommentRepository
{
    /**
     * Finds a comment by ID, returns null if not found or soft-deleted.
     */
    public function findById(int $id): ?CommentModel
    {
        return CommentModel::find($id);
    }

    /**
     * Returns top-level comments for a post (no parent), with author eager-loaded.
     *
     * @return Collection<int, CommentModel>
     */
    public function findByPost(int $postId): Collection
    {
        return CommentModel::where('post_id', $postId)
            ->whereNull('parent_id')
            ->with(['author', 'replies.author'])
            ->orderBy('created_at')
            ->get();
    }

    /**
     * Returns all comments by a specific author, ordered by newest first.
     *
     * @return Collection<int, CommentModel>
     */
    public function findByAuthor(int $authorId): Collection
    {
        return CommentModel::where('author_id', $authorId)
            ->with(['post'])
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * Creates a new comment.
     */
    public function create(int $postId, int $authorId, string $content, ?int $parentId = null): CommentModel
    {
        return CommentModel::create([
            'post_id'   => $postId,
            'author_id' => $authorId,
            'content'   => $content,
            'parent_id' => $parentId,
        ]);
    }

    /**
     * Updates comment content. Returns true if row was affected.
     */
    public function update(int $id, string $content): bool
    {
        return CommentModel::where('id', $id)->update(['content' => $content]) > 0;
    }

    /**
     * Soft-deletes a comment. Returns true if row was found and deleted.
     */
    public function delete(int $id): bool
    {
        return CommentModel::destroy($id) > 0;
    }
}
