<?php

declare(strict_types=1);

namespace Infrastructure\Jobs;

use App\Handler\RecordVisionCaptureHandler;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;

final class ProcessVisionCaptureJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;

    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(
        public readonly string $visionNodeHardwareId,
        public readonly string $filePath,
        public readonly int $fileSize,
        public readonly \DateTimeImmutable $capturedAt,
    ) {
        $this->onQueue('vision_capture_jobs');
    }

    public function handle(RecordVisionCaptureHandler $handler): void
    {
        $handler->handle(
            hardwareId: $this->visionNodeHardwareId,
            filePath: $this->filePath,
            fileSize: $this->fileSize,
            capturedAt: $this->capturedAt,
        );
    }
}
