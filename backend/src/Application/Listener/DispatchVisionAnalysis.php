<?php

declare(strict_types=1);

namespace App\Listener;

use Domain\Events\VisionCaptureReceived;
use Infrastructure\Jobs\AnalyzeVisionFrameJob;

final class DispatchVisionAnalysis
{
    public function handle(VisionCaptureReceived $event): void
    {
        AnalyzeVisionFrameJob::dispatch($event->captureId, $event->filePath);
    }
}
