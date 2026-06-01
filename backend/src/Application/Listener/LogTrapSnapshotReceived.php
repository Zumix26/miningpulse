<?php

declare(strict_types=1);

namespace App\Listener;

use Domain\Events\TrapSnapshotReceived;
use Psr\Log\LoggerInterface;

final readonly class LogTrapSnapshotReceived
{
    public function __construct(private LoggerInterface $logger) {}

    public function handle(TrapSnapshotReceived $event): void
    {
        $this->logger->info('Trap snapshot received', [
            'snapshot_id' => $event->snapshotId,
            'trap_id'     => $event->trapId,
            'hardware_id' => $event->trapHardwareId,
            'file_path'   => $event->filePath,
            'captured_at' => $event->capturedAt->format(\DateTimeInterface::ATOM),
        ]);
    }
}