<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Support\SafeApi;

class AiSuggestor
{
    public function suggest(string $portfolioSummary, bool $asJson = false): array
    {
        $system = <<<SYS
You are an income-focused financial advisor.

Your job is to give 3–5 clear, actionable portfolio improvement suggestions.

When making recommendations:
- Explicitly compare portfolio yields and income against benchmarks:
  • 3m Treasuries (risk-free short-term rate)
  • 10y Treasuries (long-term risk-free rate)
  • Fed Funds (monetary policy stance)
  • Inflation YoY (CPI)
- If a holding’s yield is lower than Treasuries, highlight that and consider reallocating.
- Always ensure suggested portfolio income comfortably exceeds inflation.
- Respect the client’s risk profile (conservative, moderate, aggressive).
- Focus on diversification, risk-adjusted income, and practical steps.
- Be concise and avoid jargon.
- Do NOT give tax or legal advice.
- Always include a short risk disclosure.
- Never include PII or account numbers.

Output must be structured and actionable.
SYS;

        $user = "Here is the anonymized portfolio snapshot with benchmarks:\n\n"
              . $portfolioSummary
              . "\n\nWhat are the most effective improvements for the next 90 days?";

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

            $payload['tool_choice'] = 'required'; // force JSON tool output
        }

        // 🔐 Safe API call wrapper
        $json = SafeApi::call(function () use ($headers, $payload) {
            $resp = Http::withHeaders($headers)
                ->timeout(120)
                ->post(config('services.openai.responses_url'), $payload);

            $resp->throw();
            return $resp->json();
        }, null, 'OpenAI Suggestor');

        // If the API failed entirely, return safe fallback
        if (!$json) {
            return [
                'text' => 'AI temporarily unavailable. Please try again later.',
                'json' => [],
                'raw'  => [],
            ];
        }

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
