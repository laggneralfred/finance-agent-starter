<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // --- OpenAI ---
    'openai' => [
        'api_key'       => env('OPENAI_API_KEY'),
        'project_id'    => env('OPENAI_PROJECT_ID'),
        'base_url'      => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
        'model'         => env('OPENAI_MODEL', 'gpt-5-mini'),
        'responses_url' => rtrim(env('OPENAI_BASE_URL', 'https://api.openai.com/v1'), '/') . '/responses',
        'temperature'   => env('OPENAI_TEMPERATURE', 0.7),
        'max_tokens'    => env('OPENAI_MAX_TOKENS', 600),
    ],

    /*
    |--------------------------------------------------------------------------
    | Portfolio Presets
    |--------------------------------------------------------------------------
    */

    'presets' => [
        'moderate' => <<<TXT
Account summary:
- Total equity: $250,000.00
- Cash available: $50,000.00
- Risk profile: moderate
Top positions (symbol | weight% | unrealized%):
- AAPL | 15.0% | +12.5%
- VOO  | 40.0% | +7.2%
- BND  | 25.0% | +3.1%
- TSLA | 10.0% | -5.0%
TXT,

        'conservative' => <<<TXT
Account summary:
- Total equity: $250,000.00
- Cash available: $100,000.00
- Risk profile: conservative
Top positions (symbol | weight% | unrealized%):
- BND  | 50.0% | +3.1%
- VOO  | 25.0% | +7.2%
- AAPL | 10.0% | +12.5%
- Cash | 15.0% | 0.0%
TXT,

        'aggressive' => <<<TXT
Account summary:
- Total equity: $250,000.00
- Cash available: $20,000.00
- Risk profile: aggressive
Top positions (symbol | weight% | unrealized%):
- TSLA | 25.0% | -5.0%
- AAPL | 25.0% | +12.5%
- ARKK | 20.0% | +15.0%
- VOO  | 20.0% | +7.2%
- BND  | 10.0% | +3.1%
TXT,
    ],

    // Default preset key
    'default' => 'moderate',

    // --- Brokers ---
    'broker' => env('BROKER', 'backup'),

    'schwab' => [
        'client_id'     => env('SCHWAB_CLIENT_ID'),
        'client_secret' => env('SCHWAB_CLIENT_SECRET'),
        'redirect_uri'  => env('SCHWAB_REDIRECT_URI'),
        'auth_url'      => env('SCHWAB_AUTH_URL', 'https://api.schwabapi.com/v1/oauth/authorize'),
        'token_url'     => env('SCHWAB_TOKEN_URL', 'https://api.schwabapi.com/v1/oauth/token'),
        'base_url'      => env('SCHWAB_BASE_URL', 'https://api.schwabapi.com/v1/sandbox'),
    ],

    'alpaca' => [
        'key'      => env('ALPACA_KEY'),
        'secret'   => env('ALPACA_SECRET'),
        'base_url' => env('ALPACA_BASE_URL', 'https://paper-api.alpaca.markets'),
    ],

    'polygon' => [
        'key'      => env('POLYGON_API_KEY'),
        'base_url' => env('POLYGON_BASE_URL', 'https://api.polygon.io'),
    ],

    'fred' => [
        'key' => env('FRED_API_KEY'),
    ],
    'initial_investment' => env('INITIAL_INVESTMENT', 0),
];
