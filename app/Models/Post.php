<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Casts\Attribute;
class Post extends Model
{
    use HasFactory;
    use SoftDeletes;
    use Sluggable;
    protected $fillable = ['title', 'content', 'author_id','image' ]; //for mass assignment


    public function author():BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }
    public function title(): Attribute
    {
        return Attribute::make(
            get: fn($value) => ucfirst($value),
            set: fn($value) => strtolower($value),
        );
    }

    // public function getRouteKeyName(): string
    // {
    //     return 'slug'; 
    // }
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'post_id');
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
