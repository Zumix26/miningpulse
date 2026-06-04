<?php

declare(strict_types=1);

namespace Infrastructure\Jobs;

use App\Query\GetInsectCountsForAllTimeByTrapId;
use Domain\Ports\AnalyticsWriterInterface;
use Domain\Ports\InsectAnalysisServiceInterface;
use Domain\Ports\TrapSnapshotRepositoryInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

final class AnalyzeInsectCountJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;

    public int $tries = 3;

    public int $timeout = 60;

    public function __construct(
        public readonly string $snapshotId,
        public readonly string $filePath,
    ) {
        $this->onQueue('trap_snapshot_analysis');
    }

    public function handle(
        TrapSnapshotRepositoryInterface $repository,
        InsectAnalysisServiceInterface $analysisService,
        AnalyticsWriterInterface $analytics,
    ): void {
        $snapshot = $repository->findById($this->snapshotId);

        if ($snapshot === null) {
            return;
        }

        $result = $analysisService->analyze($this->filePath);

        $snapshot->recordAnalysis($result);
        $repository->save($snapshot);

        try {
            $analytics->writeTrapSnapshot($snapshot);
            Cache::forget(GetInsectCountsForAllTimeByTrapId::CACHE_KEY_PREFIX.$snapshot->trapId);
        } catch (\Throwable $e) {
            Log::error('Failed to write trap snapshot to ClickHouse', [
                'snapshot_id' => $this->snapshotId,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
