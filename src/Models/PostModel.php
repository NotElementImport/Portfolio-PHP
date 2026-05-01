<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * Post model, based on Eloquent,
 * Contains a Title, Content, Author.
 *
 * Automatic fields: Slug, Preview.
 *
 * Database indexes: id (PK), slug (unique), author_id, created_at, FULLTEXT(title, content)
 *
 * @property int         $id
 * @property int         $author_id
 * @property string      $slug        URL-safe unique identifier derived from title
 * @property string      $title
 * @property string      $preview     Auto-generated plain-text excerpt (max 200 chars)
 * @property string      $content     Full HTML content
 * @property bool        $active
 * @property string      $created_at
 * @property string      $updated_at
 * @property string|null $deleted_at
 *
 * @property-read UserModel $author
 * @property-read \Illuminate\Database\Eloquent\Collection<CommentModel> $comments
 */
final class PostModel extends Model
{
    use SoftDeletes;

    protected $table      = "posts";
    public    $timestamps = true;

    protected $fillable = ["slug", "title", "preview", "content", "active", "author_id"];

    /**
     * Registers model events:
     * - creating: generates slug and preview before insert
     * - updating: regenerates slug if title changed, preview if content changed
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (PostModel $post) {
            $post->slug    = static::generateUniqueSlug($post->title);
            $post->preview = static::generatePreview($post->content);
        });

        static::updating(function (PostModel $post) {
            if ($post->isDirty('title'))
                $post->slug = static::generateUniqueSlug($post->title, $post->id);
            if ($post->isDirty('content'))
                $post->preview = static::generatePreview($post->content);
        });
    }

    /**
     * Generates a URL-safe slug from the given title, guaranteed to be unique.
     *
     * Fetches all existing slugs matching "base*" in one query (including soft-deleted rows),
     * extracts the highest numeric suffix, and returns "base-{max+1}" if a conflict exists.
     *
     * @param string   $title     Source text for the slug
     * @param int|null $excludeId Row ID to exclude from the uniqueness check (used on update)
     */
    private static function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $base = Str::slug($title);

        $existing = static::withTrashed()
            ->where('slug', 'like', "{$base}%")
            ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
            ->pluck('slug');

        if ($existing->isEmpty() || !$existing->contains($base))
            return $base;

        $max = $existing
            ->map(fn($slug) => preg_match("/^{$base}-(\d+)$/", $slug, $m) ? (int) $m[1] : 0)
            ->max();

        return "{$base}-" . ($max + 1);
    }

    /**
     * Generates a plain-text preview by stripping HTML tags and trimming to the given length.
     *
     * @param string $content Raw HTML content
     * @param int    $length  Maximum number of characters (default 200)
     */
    private static function generatePreview(string $content, int $length = 200): string
    {
        return Str::limit(strip_tags($content), $length);
    }

    /** @return \Illuminate\Database\Eloquent\Relations\BelongsTo<UserModel, self> */
    public function author()
    {
        return $this->belongsTo(UserModel::class, "author_id");
    }

    /** @return \Illuminate\Database\Eloquent\Relations\HasMany<CommentModel> */
    public function comments()
    {
        return $this->hasMany(CommentModel::class, "post_id");
    }
}