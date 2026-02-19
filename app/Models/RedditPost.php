<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RedditPost extends Model
{
    protected $fillable = ['subreddit', 'title', 'content', 'ups', 'url', 'fetched_at', 'processed_at', 'reddit_url'];

    public function generatedPosts()
    {
        return $this->hasMany(GeneratedPost::class);
    }
}
