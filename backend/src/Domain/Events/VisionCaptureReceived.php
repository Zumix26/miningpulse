<?php

declare(strict_types=1);

namespace Domain\Events;

final readonly class VisionCaptureReceived
{
    public function __construct(
        public string $captureId,
        public string $visionNodeId,
        public string $visionNodeHardwareId,
        public string $filePath,
        public \DateTimeImmutable $capturedAt,
    ) {}
}
