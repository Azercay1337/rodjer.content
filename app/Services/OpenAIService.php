<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OpenAIService
{
    public function generateFromReddit(string $title, string $url): ?string
    {
        $templates = [
            'uk' => [
                "Ти побачив заголовок: {$title}. Напиши емоційний пост у стилі Threads, який викликає інтерес і завершуй його питанням. Джерело: {$url}",
                "Заголовок: {$title}. Напиши свою особисту думку у форматі Threads. Що ти про це думаєш? Заверши джерелом: {$url}",
                "Прочитавши: {$title}, що б ти написав у соцмережі? Зроби це коротко та влучно. Джерело: {$url}",
                "Тема: {$title}. Поділись враженням або зроби провокаційне твердження. Заверши джерелом: {$url}",
                "Уяви, що новина: {$title} — це частина глобальної проблеми. Як ти це прокоментуєш у Threads? Джерело: {$url}",
                "Просто подумай: {$title}. Це ж абсурд чи правда життя? Зроби короткий пост з власною емоцією. Джерело: {$url}",
            ],

            'en' => [
                "You've just read the headline: {$title}. Write a personal take in Threads-style. What’s your reaction? End with: Source: {$url}",
                "Headline: {$title}. Imagine you're posting to spark outrage or curiosity. What would you write? Source: {$url}",
                "Just saw this: {$title}. Time for a hot take. Make it short, punchy, and emotional. Source: {$url}",
                "Read this: {$title}. What’s your honest opinion? Put it into one strong paragraph. Source: {$url}",
                "Topic: {$title}. Pretend this is the start of a trending conversation. What's your angle? Source: {$url}",
                "This headline caught my attention: {$title}. If you had 280 characters to express a reaction — what would it be? Source: {$url}",
            ],
        ];

        $systemPrompts = [
            'uk' => "Ти — копірайтер у соціальних мережах. Створюй короткі, емоційні, вірусні пости у стилі Threads на основі заголовків з Reddit. Завжди завершуй питанням або закликом до дії. В кінці додавай фразу: Джерело: {url}. Додай 3–5 хештегів англійською без емодзі, через #, без пробілів. Використову Українсьюку мову для відповіді.",
            'en' => "You are a social media copywriter. Your task is to write short, catchy, engaging posts based on Reddit headlines for Threads. Posts must provoke discussion, end with a question or CTA, and always include the phrase 'Source: {url}' at the end. Add 3–5 relevant hashtags in English, no emojis, no spaces. Use English language in answer.",
        ];

        $tones = [
            'uk' => [
                'ironic' => 'Використовуй іронічний або саркастичний тон.',
//                'shocking' => 'Використовуй драматичний і шокуючий тон.',
                'neutral' => 'Дотримуйся нейтрального та інформативного тону.',
            ],
            'en' => [
                'ironic' => 'Use an ironic or sarcastic tone.',
//                'shocking' => 'Use a dramatic and shocking tone.',
                'neutral' => 'Keep the tone neutral and informative.',
            ],
        ];

        $languages = ['uk', 'en'];
        $language = $languages[random_int(0, 1)];
        $toneKey = array_rand($tones[$language]);
        $toneInstruction = $tones[$language][$toneKey];
        $prompt = $templates[$language][array_rand($templates[$language])];

        $response = Http::withToken(env('OPENAI_API_KEY'))
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompts[$language]],
                    [
                        'role' => 'user',
                        'content' => $prompt . ' ' . $toneInstruction,
                    ],
                ],
                'temperature' => 0.7,
            ]);

        return $response->successful()
            ? trim($response->json('choices.0.message.content'))
            : null;
    }
}
