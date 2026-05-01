<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Represents a registered user.
 *
 * @property int         $id
 * @property string      $username
 * @property string      $password_hash
 * @property bool        $active
 * @property string      $created_at
 * @property string      $updated_at
 * @property string|null $deleted_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<PostModel> $posts
 */
final class UserModel extends Model
{
    use SoftDeletes;

    protected $table      = 'users';
    public    $timestamps = true;

    protected $fillable = ['username', 'password_hash'];
    protected $hidden   = ['password_hash', 'deleted_at', 'created_at', 'updated_at'];

    public function posts()
    {
        return $this->hasMany(PostModel::class, 'author_id');
    }
}
