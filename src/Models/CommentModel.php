<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Represents a comment on a post, optionally nested under a parent comment.
 *
 * Indexes: id (PK), post_id, author_id, parent_id
 *
 * @property int         $id
 * @property int         $post_id
 * @property int         $author_id
 * @property int|null    $parent_id
 * @property string      $content
 * @property string      $created_at
 * @property string      $updated_at
 * @property string|null $deleted_at
 *
 * @property-read UserModel    $author
 * @property-read PostModel    $post
 * @property-read CommentModel|null $parent
 * @property-read \Illuminate\Database\Eloquent\Collection<CommentModel> $replies
 */
final class CommentModel extends Model
{
    use SoftDeletes;

    protected $table      = 'comments';
    public    $timestamps = true;

    protected $fillable = ['post_id', 'author_id', 'content', 'parent_id'];

    public function author()
    {
        return $this->belongsTo(UserModel::class, 'author_id');
    }

    public function post()
    {
        return $this->belongsTo(PostModel::class, 'post_id');
    }

    public function parent()
    {
        return $this->belongsTo(CommentModel::class, 'parent_id');
    }

    /** @return \Illuminate\Database\Eloquent\Relations\HasMany<CommentModel> */
    public function replies()
    {
        return $this->hasMany(CommentModel::class, 'parent_id');
    }
}
