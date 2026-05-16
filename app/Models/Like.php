<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
class Like extends Model
{
    protected $fillable = ['likeable_type', 'author_id','post_id'];
    public function author():BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
    public function likeable(): MorphTo
    {
        return $this->morphTo(); 
    }
}
