<?php

return [
    'gitlab' => [
        'url' => env('GITLAB_URL', 'https://gitlab.com'),
        'token' => env('GITLAB_TOKEN'),
        'webhook_secret' => env('GITLAB_WEBHOOK_SECRET'),
    ],

    'slack' => [
        'webhook_url' => env('SLACK_WEBHOOK_URL'),
        'channel' => env('SLACK_CHANNEL', '#monitoring'),
    ],

    'whatsapp' => [
        'api_url' => env('WHATSAPP_API_URL'),
        'token' => env('WHATSAPP_TOKEN'),
        'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
        'security_team' => explode(',', env('WHATSAPP_SECURITY_TEAM', '')),
    ],
];