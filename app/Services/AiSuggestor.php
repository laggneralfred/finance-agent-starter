<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AiSuggestor
{
    public function suggest(string $portfolioSummary, bool $asJson = false): array
    {
        $system = <<<SYS
You are an investment assistant. Give 3–5 concrete, actionable suggestions.
- Be concise, avoid jargon.
- Use evidence-based reasoning (fees, diversification, risk).
- Do NOT give tax/legal advice; include a short risk disclosure.
- Never include PII or account numbers.
SYS;

        $user = "Here is the portfolio snapshot (anonymized):\n\n"
              . $portfolioSummary
              . "\n\nWhat are the highest-leverage improvements for the next 90 days?";

        $headers = [
            'Authorization'  => 'Bearer ' . config('services.openai.api_key'),
            'OpenAI-Project' => config('services.openai.project_id'),
        ];

        $payload = [
            'model'             => config('services.openai.model', 'gpt-4o-mini'),
            'input'             => [
                ['role' => 'system', 'content' => $system],
                ['role' => 'user',   'content' => $user],
            ],
            'max_output_tokens' => 600,
            'temperature'       => 0.3,
        ];

        // JSON schema mode
        if ($asJson) {
            $payload['tools'] = [[
                'type'        => 'function',
                'name'        => 'investment_suggestions',
                'description' => 'Return 3–5 portfolio improvement suggestions',
                'parameters'  => [
                    'type'       => 'object',
                    'properties' => [
                        'suggestions' => [
                            'type'  => 'array',
                            'items' => [
                                'type'       => 'object',
                                'properties' => [
                                    'title'        => ['type' => 'string'],
                                    'rationale'    => ['type' => 'string'],
                                    'action'       => ['type' => 'string'],
                                    'time_horizon' => ['type' => 'string'],
                                ],
                                'required' => ['title', 'rationale', 'action', 'time_horizon'],
                            ],
                        ],
                    ],
                    'required' => ['suggestions'],
                ],
            ]];

            // force JSON tool output
            $payload['tool_choice'] = 'required';
        }

        $resp = Http::withHeaders($headers)
            ->timeout(120)
            ->post(config('services.openai.responses_url'), $payload);

        $resp->throw();
        $json = $resp->json();

        // Parse response
        if ($asJson) {
            $args = data_get($json, 'output.0.arguments');
            if ($args) {
                $decoded = json_decode($args, true);
                $content = $decoded ?: ['error' => 'Invalid JSON returned.'];
            } else {
                $content = ['error' => 'No JSON returned.'];
            }
        } else {
            $messages = collect(data_get($json, 'output', []))
                ->where('type', 'message')
                ->pluck('content')
                ->flatten(1)
                ->where('type', 'output_text')
                ->pluck('text');

            $content = $messages->isNotEmpty()
                ? $messages->implode("\n\n")
                : 'No suggestion returned.';
        }

        return [
            'text' => is_string($content) ? $content : null,
            'json' => is_array($content) ? $content : null,
            'raw'  => $json,
        ];
    }
}
