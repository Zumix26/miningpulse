<?php

declare(strict_types=1);

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class TestRabbitMQJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, SerializesModels;

    private string $payload;

    public string $queue = 'telemetry_queue';

    public function __construct(string $payload = 'test')
    {
        $this->payload = $payload;
    }

    public function handle(): void
    {
        Log::info('RabbitMQ job received', ['payload' => $this->payload]);
    }
}
