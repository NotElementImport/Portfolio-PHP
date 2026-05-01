<?php

namespace App\Repository;

use App\Dto\PostSearchDto;
use App\Models\PostModel;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Collection;

final class PostRepository
{
    private const ALLOWED_SORTS = ['id', 'slug', 'title', 'created_at'];

    /**
     * Finds a post by its primary key, returns null if not found.
     */
    public function findById(int $id): ?PostModel
    {
        return PostModel::query()
            ->with('author')
            ->find($id);
    }

    /**
     * Finds a post by its unique slug, returns null if not found.
     */
    public function findBySlug(string $slug): ?PostModel
    {
        return PostModel::where('slug', $slug)
            ->with('author')
            ->first();
    }

    /**
     * Creates a new post. Slug and preview are generated automatically by the model.
     *
     * @param array{title: string, content: string, active: bool, author_id: int} $data
     */
    public function create(array $data): PostModel
    {
        return PostModel::create($data);
    }

    /**
     * Updates fields of an existing post by ID.
     * Returns true if any row was affected.
     *
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): bool
    {
        $post = PostModel::find($id);

        if ($post === null)
            return false;

        return $post->update($data);
    }

    /**
     * Soft-deletes a post by ID.
     * Returns true if the row was found and deleted.
     */
    public function delete(int $id): bool
    {
        return PostModel::destroy($id) > 0;
    }

    /**
     * Searches posts with optional full-text query, author filter, and sorting.
     *
     * Sort format: "column" for ASC, "-column" for DESC.
     * Allowed columns: id, slug, title, created_at.
     *
     * @return Paginator<PostModel>
     */
    public function search(PostSearchDto $dto): Paginator
    {
        $query = PostModel::query()->with('author');

        if ($dto->q !== null && $dto->q !== '')
            $query->whereFullText(['title', 'content'], $dto->q);

        if ($dto->authorId !== null)
            $query->where('author_id', $dto->authorId);

        if ($dto->sort !== null) {
            $desc   = str_starts_with($dto->sort, '-');
            $column = ltrim($dto->sort, '-');

            if (in_array($column, self::ALLOWED_SORTS, true)) {
                $query->orderBy($column, $desc ? 'desc' : 'asc');
            }
        }

        return $query->simplePaginate($dto->perPage, ['*'], 'page', $dto->page);
    }
}
