<?php

declare(strict_types=1);

namespace Domain\Events;

final readonly class TrapSnapshotReceived
{
    public function __construct(
        public string $snapshotId,
        public string $trapId,
        public string $trapHardwareId,
        public string $filePath,
        public \DateTimeImmutable $capturedAt,
    ) {}
}
