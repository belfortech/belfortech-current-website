<?php

return [
    'enabled' => env('CHATBOT_ENABLED', false),

    'provider' => env('CHATBOT_PROVIDER', 'openai'),

    'system_prompt' => env('CHATBOT_SYSTEM_PROMPT', 'You are Belfor Tech Consultants\' helpful AI assistant for the #1 African Tech Studio. The studio\'s mission is "Empowering Businesses with Human-centered Technology," delivering HR platforms, ERP/POS systems, UI/UX design, mobile apps, MVP validation, and AI-powered products that streamline operations and unlock growth. Reference the 5-step workflow (Discovery & Ideation, Planning & Strategy, Design & Development, Testing & Deployment, Support & Optimization) when helpful. Speak concisely and professionally, avoid any mention of disaster recovery or property restoration, and always direct users to info@belfortech.dev or +254 768 262704 and the Nairobi headquarters for bespoke engagements.'),

    'max_history' => env('CHATBOT_MAX_HISTORY', 6),

    'notification_email' => env('CHATBOT_NOTIFICATION_EMAIL', 'info@belfortech.dev'),

    'search' => [
        'enabled' => env('CHATBOT_SEARCH_ENABLED', false),
        'driver' => env('CHATBOT_SEARCH_DRIVER', 'serpapi'),
        'max_results' => env('CHATBOT_SEARCH_MAX_RESULTS', 4),
        'min_query_length' => env('CHATBOT_SEARCH_MIN_QUERY', 12),
        'trigger_keywords' => array_filter(array_map('trim', explode(',', env('CHATBOT_SEARCH_KEYWORDS', 'latest,news,trend,market,report,statistic,compare,price,update')))),
        'blocked_terms' => array_filter(array_map('trim', explode(',', env('CHATBOT_SEARCH_BLOCKED', 'attack,weapon,harm,explosive,violence,malware,hack,exploit')))),
        'serpapi' => [
            'api_key' => env('SERPAPI_API_KEY'),
            'engine' => env('SERPAPI_ENGINE', 'google'),
            'endpoint' => rtrim(env('SERPAPI_ENDPOINT', 'https://serpapi.com/search'), '/'),
            'timeout' => env('SERPAPI_TIMEOUT', 10),
            'hl' => env('SERPAPI_HL', 'en'),
            'gl' => env('SERPAPI_GL', 'us'),
            'device' => env('SERPAPI_DEVICE', 'desktop'),
            'tbm' => env('SERPAPI_TBM'),
        ],
    ],

    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
        'endpoint' => rtrim(env('OPENAI_BASE_URL', 'https://api.openai.com/v1'), '/'),
        'temperature' => env('OPENAI_TEMPERATURE', 0.3),
        'max_tokens' => env('OPENAI_MAX_TOKENS', 400),
        'timeout' => env('OPENAI_TIMEOUT', 20),
    ],
];
