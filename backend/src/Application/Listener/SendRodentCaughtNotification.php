<?php

declare(strict_types=1);

namespace App\Listener;

use Domain\Events\RodentCaught;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

final class SendRodentCaughtNotification implements ShouldQueue
{
    public string $queue = 'notifications';

    public int $tries = 3;

    public function __construct() {}

    public function handle(RodentCaught $event): void
    {
        Log::info('Rodent caught', [
            'trap_id' => $event->trapId,
            'trap_name' => $event->trapName,
            'caught_at' => $event->caughtAt,
            'battery_level' => $event->batteryLevel,
        ]);
    }
}
