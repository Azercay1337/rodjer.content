<?php

namespace App\Services;

use App\Models\RedditPost;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class RedditService
{
    public function fetchFromSubreddits(array $subreddits, int $minUpvotes = 100): void
    {
        $auth = Http::asForm()
            ->withHeaders([
                'User-Agent' => env('REDDIT_USER_AGENT'),
            ])
            ->withBasicAuth(env('REDDIT_CLIENT_ID'), env('REDDIT_CLIENT_SECRET'))
            ->post('https://www.reddit.com/api/v1/access_token', [
                'grant_type' => 'password',
                'username' => env('REDDIT_USERNAME'),
                'password' => env('REDDIT_PASSWORD'),
            ]);

        $accessToken = $auth->json('access_token');

        foreach ($subreddits as $subreddit) {
            $response = Http::withToken($accessToken)
                ->get("https://oauth.reddit.com/r/{$subreddit}/new", [
                    'limit' => 10,
                ]);

            $posts = $response->json('data.children');

            foreach ($posts as $item) {
                $data = $item['data'];
                if ($data['ups'] >= $minUpvotes) {
                    $permalink = $data['permalink'] ?? '';
                    $permalink = 'https://reddit.com' . $permalink;
                    RedditPost::updateOrCreate(
                        ['reddit_url' => $permalink],
                        [
                            'subreddit' => $subreddit,
                            'title' => $data['title'],
                            'content' => $data['selftext'] ?? '',
                            'ups' => $data['ups'],
                            'fetched_at' => now(),
                            'created_at' => Carbon::createFromTimestamp($data['created_utc']),
                            'url' => $data['url'],
                        ]
                    );
                }
            }
        }
    }
}
