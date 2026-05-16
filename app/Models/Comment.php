<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comment extends Model
{
    use HasFactory;
    protected $fillable = ['content', 'author_id','post_id'];
    public function author():BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
    public function post():BelongsTo
    {
        return $this->belongsTo(User::class, 'post_id');
    }
    public function isLikedBy(User $user)
    {
        return $this->likes()->where('author_id', $user->id)->exists();
    }

    public function likes(): MorphMany
    {
        return $this->morphMany(Like::class, 'likeable');
    }
}
