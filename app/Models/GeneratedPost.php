<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneratedPost extends Model
{
    protected $fillable = ['reddit_post_id', 'text', 'generated_at', 'approved', 'published_at'];

    public function redditPost()
    {
        return $this->belongsTo(RedditPost::class);
    }
}
