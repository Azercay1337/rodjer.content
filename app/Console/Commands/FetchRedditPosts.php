<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RedditService;

class FetchRedditPosts extends Command
{
    protected $signature = 'reddit:fetch-posts';
    protected $description = 'Fetch new posts from subreddit';

    public function handle(RedditService $reddit)
    {
        $reddit->fetchFromSubreddits([
            'technology',
            'futurology',
            'startups',
            'machinelearning',
            'openai',
        ]);
        $this->info("Fetched posts from");
    }
}
