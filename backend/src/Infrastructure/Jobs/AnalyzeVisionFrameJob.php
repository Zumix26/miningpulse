<?php

declare(strict_types=1);

namespace Infrastructure\Jobs;

use App\Query\GetVisionDetectionsForAllTimeBySensorId;
use Domain\Ports\AnalyticsWriterInterface;
use Domain\Ports\VisionAnalysisServiceInterface;
use Domain\Ports\VisionCaptureRepositoryInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

final class AnalyzeVisionFrameJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;

    public int $tries = 3;

    public int $timeout = 60;

    public function __construct(
        public readonly string $captureId,
        public readonly string $filePath,
    ) {
        $this->onQueue('vision_analysis');
    }

    public function handle(
        VisionCaptureRepositoryInterface $repository,
        VisionAnalysisServiceInterface $analysisService,
        AnalyticsWriterInterface $analytics,
    ): void {
        $capture = $repository->findById($this->captureId);

        if ($capture === null) {
            return;
        }

        $result = $analysisService->analyze($this->filePath);

        // Result is expected to be {detection: 'fire'|'smoke'|'intrusion'|'none', confidence: float}.
        // TODO: link a high-confidence, non-'none' detection to the originating IncidentEvent
        // (via IncidentEvent::confirm()/markFalsePositive()) — separate task.
        $capture->recordAnalysis($result);
        $repository->save($capture);

        try {
            $analytics->writeVisionCapture($capture);
            Cache::forget(GetVisionDetectionsForAllTimeBySensorId::CACHE_KEY_PREFIX.$capture->visionNodeId);
        } catch (\Throwable $e) {
            Log::error('Failed to write vision capture to ClickHouse', [
                'capture_id' => $this->captureId,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
