<?php

namespace App\Services;
use App\Models\GeneratedPost;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class TelegramService
{
    public function sendMessage(string $message, int $postId): void
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $message,
            'parse_mode' => 'HTML',
            'reply_markup' => json_encode([
                'inline_keyboard' => [
                    [['text' => '👍 Апрув', 'callback_data' => "approve_{$postId}"]]
                ]
            ]),
        ]);
    }

    public function pollUpdates()
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $offset = Cache::get('telegram_update_offset', 0);

        $response = Http::get("https://api.telegram.org/bot{$token}/getUpdates", [
            'offset' => $offset,
            'timeout' => 5,
        ]);

        if (!$response->successful()) {
            return;
        }

        foreach ($response->json('result') as $update) {
            Cache::put('telegram_update_offset', $update['update_id'] + 1);

            if (isset($update['callback_query'])) {
                $this->handleCallback($update['callback_query']);
            }
        }
    }

    private function handleCallback(array $callback)
    {
        $data = $callback['data'];
        $messageId = $callback['message']['message_id'];
        $chatId = $callback['message']['chat']['id'];

        if (str_starts_with($data, 'approve_')) {
            $postId = (int) str_replace('approve_', '', $data);

            GeneratedPost::where('id', $postId)->update(['approved' => true]);

            // Удалим кнопку
            Http::post("https://api.telegram.org/bot" . env('TELEGRAM_BOT_TOKEN') . "/editMessageReplyMarkup", [
                'chat_id' => $chatId,
                'message_id' => $messageId,
                'reply_markup' => json_encode(['inline_keyboard' => []]),
            ]);
        }
    }
}
