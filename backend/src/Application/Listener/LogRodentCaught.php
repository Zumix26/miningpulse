<?php

declare(strict_types=1);

namespace App\Listener;

use Domain\Events\RodentCaught;
use Psr\Log\LoggerInterface;

final readonly class LogRodentCaught
{
    public function __construct(private LoggerInterface $logger) {}

    public function handle(RodentCaught $event): void
    {
        $this->logger->info('Rodent caught', [
            'trap_id'       => $event->trapId,
            'trap_name'     => $event->trapName,
            'catch_id'      => $event->rodentCatchId,
            'battery_level' => $event->batteryLevel,
            'caught_at'     => $event->caughtAt,
        ]);
    }
}
