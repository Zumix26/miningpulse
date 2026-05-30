<?php

declare(strict_types=1);

namespace Infrastructure\Jobs;

use App\Handler\RecordTrapSnapshotHandler;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;

final class ProcessTrapSnapshotJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;

    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(
        public readonly string $trapHardwareId,
        public readonly string $filePath,
        public readonly int $fileSize,
        public readonly \DateTimeImmutable $capturedAt,
    ) {
        $this->onQueue('trap_photo_jobs');
    }

    public function handle(RecordTrapSnapshotHandler $handler): void
    {
        $handler->handle(
            hardwareId: $this->trapHardwareId,
            filePath: $this->filePath,
            fileSize: $this->fileSize,
            capturedAt: $this->capturedAt,
        );
    }
}
