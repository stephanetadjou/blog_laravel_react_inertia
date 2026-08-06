<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class Post extends Model
{
    use HasFactory;


    protected $fillable = [
        'title', 
        'description',
        'image',
        'user_id'
    ];

    protected $appends = ['is_liked','likes_count'];
    protected $wirh = ['likedBy'];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function likedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class,'posts_likes');
    }

    public funtion getIsLikedAttribute(): bool
    {
        retun Auth::check() && $this->likedBy->contrains('id',Auth::id())
    }

    public function getLikedCountAttribute(): int 
    {
        retun $this->likedBy->count();
    }
}
