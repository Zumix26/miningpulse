<?php

declare(strict_types=1);

return [

    'vision_analysis' => [
        'url' => env('VISION_ANALYSIS_URL', 'http://vision-ai:5000/analyze'),
    ],

    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN', ''),
        'chat_id' => env('TELEGRAM_CHAT_ID', ''),
    ],

];
