<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TelegramService;

class PollTelegramUpdates extends Command
{
    protected $signature = 'telegram:poll';
    protected $description = 'Poll Telegram updates and mark approved posts';

    public function handle(TelegramService $telegramService)
    {
        $telegramService->pollUpdates();
        $this->info('Telegram updates polled and handled.');
    }
}
