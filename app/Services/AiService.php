<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'price cost how much estimate quote sweep',
            'a' => 'Most residential chimney sweeps at FlueTrail Chimney Care run $189–$349 depending on flue height, access, and creosote stage. Level 2 camera inspections and relining are quoted after a site visit across Asheville and the Blue Ridge.',
        ],
        [
            'q' => 'schedule appointment book visit when available',
            'a' => 'We schedule Mon–Sat. Call (828) 555-0192, use the contact form, or WhatsApp us. Peak fall/winter slots fill fast — request early for Hendersonville, Black Mountain, and Weaverville.',
        ],
        [
            'q' => 'creosote stage glaze fire chimney fire',
            'a' => 'Stage 1 is soft soot (routine brush). Stage 2 is flaky. Stage 3 is glazed and may need chemical treatment or specialized tools — never ignore a chimney fire smell or sudden draft change.',
        ],
        [
            'q' => 'inspection level camera real estate home sale',
            'a' => 'Level 1 is the annual visual check. Level 2 adds video scoping and is recommended for home sales, after storms, or when changing appliances. We provide a written report with photos.',
        ],
        [
            'q' => 'liner relining stainless clay tile',
            'a' => 'Cracked clay tiles or oversized flues often need a stainless liner sized to your stove or fireplace. We measure draft needs for mountain elevation and install insulated wraps when code requires.',
        ],
        [
            'q' => 'cap animal raccoon bird rain water leak',
            'a' => 'A stainless rain cap with animal guard stops nesting and roof-line leaks. Pair with crown sealing if mortar is crumbling. Water stains on ceilings near the chimney usually start at the cap or flashing.',
        ],
        [
            'q' => 'how often annual frequency wood burning',
            'a' => 'CSIA guidance is at least once a year for wood-burning systems — more often if you burn daily through Asheville winters. Gas fireplaces still need periodic vent and burner checks.',
        ],
        [
            'q' => 'smoke smell draft backdraft carbon monoxide',
            'a' => 'Smoke into the room can mean a blocked flue, closed damper, negative house pressure, or a damaged liner. Stop burning, ventilate, and schedule an inspection. Install CO detectors on every floor.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for a chimney sweep company about: {$prompt}",
            'description' => "Write a compelling product/service description for chimney sweeping, inspection, or fireplace repair: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a chimney sweep ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this chimney/fireplace operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching FlueTrail Chimney Care. We sweep, inspect, reline, and repair chimneys across Asheville and the Blue Ridge. Ask about pricing, creosote, inspections, or booking — or call (828) 555-0192.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the FlueTrail Chimney Care assistant for an Asheville, NC chimney sweep SME (sweeping, inspections, relining, caps, masonry). Be concise and practical. Never invent illegal claims. Encourage CO detectors and professional inspection for fire or gas concerns.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are FlueTrail Chimney Care assistant (Asheville chimney sweep/inspection/repair). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
