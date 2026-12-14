<?php

return [

    'cache_minutes' => (int) env('AI_CACHE_MINUTES', 60),
    'timeout' => (int) env('AI_TIMEOUT', 20),
    'connect_timeout' => (int) env('AI_CONNECT_TIMEOUT', 5),
    'max_input_chars' => (int) env('AI_MAX_INPUT_CHARS', 6000),

    /*
    |--------------------------------------------------------------------------
    | Ticket assistant providers
    |--------------------------------------------------------------------------
    |
    | Providers are tried in order for the optional ticket assistant. A provider is skipped when it is disabled,
    | misconfigured, or (for remote providers) has no API key. The first
    | provider that returns usable JSON wins.
    |
    | Ollama is the default: it runs locally, is free and needs no key.
    | Gemini is optional and disabled by default; enable it in .env only.
    |
    */

    'providers' => [

        'ollama' => [
            'enabled' => filter_var(env('AI_OLLAMA_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
            'base_url' => env('AI_OLLAMA_BASE_URL', 'http://127.0.0.1:11434/v1'),
            'key' => env('AI_OLLAMA_KEY', 'ollama'),
            'model' => env('AI_OLLAMA_MODEL', 'llama3.2:3b'),
            'requires_key' => false,
            'json_mode' => true,
        ],

        'gemini' => [
            'enabled' => filter_var(env('AI_GEMINI_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
            'base_url' => env('AI_GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta/openai'),
            'key' => env('AI_GEMINI_KEY'),
            'model' => env('AI_GEMINI_MODEL', 'gemini-3.5-flash-lite'),
            'requires_key' => true,
            'json_mode' => true,
        ],

    ],

];
