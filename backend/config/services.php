<?php

declare(strict_types=1);

return [

    'insect_analysis' => [
        'url' => env('INSECT_ANALYSIS_URL', 'http://insect-ai:5000/analyze'),
    ],

    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN', ''),
        'chat_id'   => env('TELEGRAM_CHAT_ID', ''),
    ],

];