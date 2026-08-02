<?php

declare(strict_types=1);

namespace App\Listener;

use Domain\Events\VisionCaptureReceived;
use Psr\Log\LoggerInterface;

final readonly class LogVisionCaptureReceived
{
    public function __construct(private LoggerInterface $logger) {}

    public function handle(VisionCaptureReceived $event): void
    {
        $this->logger->info('Vision capture received', [
            'capture_id' => $event->captureId,
            'vision_node_id' => $event->visionNodeId,
            'hardware_id' => $event->visionNodeHardwareId,
            'file_path' => $event->filePath,
            'captured_at' => $event->capturedAt->format(\DateTimeInterface::ATOM),
        ]);
    }
}
