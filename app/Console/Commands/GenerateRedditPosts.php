<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RedditPost;
use App\Models\GeneratedPost;
use App\Services\OpenAIService;
use Carbon\Carbon;
use App\Services\TelegramService;

class GenerateRedditPosts extends Command
{
    protected $signature = 'generate-reddit-posts';

    protected $description = 'Command description';

    public function handle(OpenAIService $openAI)
    {
        $posts = RedditPost::whereNull('processed_at')->limit(1)->get();

        foreach ($posts as $post) {
            $text = $openAI->generateFromReddit($post->title, $post->url);

            if ($text) {
                $generatedPost = GeneratedPost::create([
                    'reddit_post_id' => $post->id,
                    'text' => $text,
                    'generated_at' => Carbon::now(),
                ]);
                app(TelegramService::class)->sendMessage($text, $generatedPost->id);
            }

            $post->update(['processed_at' => Carbon::now()]);
        }

        $this->info('Генерация завершена.');

    }
}
