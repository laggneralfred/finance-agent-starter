<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Portfolio Presets
    |--------------------------------------------------------------------------
    | These presets can be selected from the UI. Each has a label and snapshot.
    |--------------------------------------------------------------------------
    */

    'presets' => [
        'moderate' => <<<TXT
Account summary:
- Total equity: $400.000.00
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
- Total equity: $400.000.00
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
- Total equity: $400.000.00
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

];
