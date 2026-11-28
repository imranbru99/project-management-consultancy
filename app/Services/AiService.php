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
            'q' => 'pmo setup playbook governance cadence raci reporting',
            'a' => 'Keelstone stands up lean PMOs with stage gates, RACI, status packs, and tooling matched to how your Austin teams already work — so governance survives real delivery pressure.',
        ],
        [
            'q' => 'schedule recovery float critical path baseline rebaseline late',
            'a' => 'Schedule recovery starts with network logic and resource contention, then a re-baseline sponsors can fund. Call (512) 555-0144 to book a recovery workshop.',
        ],
        [
            'q' => 'risk workshop decision log trade-off executive register',
            'a' => 'Risk & decision workshops turn vague worry into ranked risks, owners, and decision criteria. Outputs land in your project record so follow-through is measurable.',
        ],
        [
            'q' => 'portfolio dashboard kpi status burn milestone board',
            'a' => 'Portfolio dashboards define KPI definitions and visual packs that stop status-rainbow reporting — sized for board packs and weekly ops reviews.',
        ],
        [
            'q' => 'capital project controls capex earned value change contingency',
            'a' => 'Capital project controls cover earned-value lite, change logs, contingency draw rules, and contractor coordination rituals for facilities and infrastructure programs.',
        ],
        [
            'q' => 'agile coaching backlog sprint hybrid waterfall product',
            'a' => 'We coach hybrid Agile for product/IT portfolios that still need dates — backlog hygiene, sprint realism, and release planning that coexist with capital schedules.',
        ],
        [
            'q' => 'schedule quote austin round rock san antonio cost price',
            'a' => 'Call or text (512) 555-0144, use the contact form, or WhatsApp us. Workshops across Austin, Round Rock, and San Antonio are usually available within a week. Pricing depends on engagement scope and duration.',
        ],
        [
            'q' => 'how long engagement timeline deliverable proposal',
            'a' => 'Typical PMO setups run 4–8 weeks; schedule recovery intensives often 1–3 weeks. Ask for a written proposal with milestones when you book.',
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
            'blog' => "Write a concise SEO blog post outline and intro for a project management consultancy about: {$prompt}",
            'description' => "Write a compelling service description for PMO / project consulting: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a project management consultancy SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this project consulting / PMO operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Keelstone Project Controls. We provide PMO setup, schedule recovery, risk workshops, portfolio dashboards, and capital project controls across Austin and Central Texas. Ask about engagements or call (512) 555-0144 for a proposal.';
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
                        'content' => 'You are the Keelstone Project Controls assistant for an Austin, TX project management consultancy. Be concise, practical, and focused on PMO setup, schedule recovery, risk workshops, portfolio dashboards, capital project controls, Agile coaching, and scheduling. Never invent illegal claims or guaranteed outcomes.',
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
                            ['text' => "You are Keelstone Project Controls assistant (Austin PMO consulting). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
