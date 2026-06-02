<?php

declare(strict_types=1);

namespace Infrastructure\Jobs;

use Domain\Ports\InsectAnalysisServiceInterface;
use Domain\Ports\TrapSnapshotRepositoryInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;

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
        $this->onQueue('photo_queue');
    }

    public function handle(
        TrapSnapshotRepositoryInterface $repository,
        InsectAnalysisServiceInterface $analysisService,
    ): void {
        $snapshot = $repository->findById($this->snapshotId);

        if ($snapshot === null) {
            return;
        }

        $result = $analysisService->analyze($this->filePath);

        $snapshot->recordAnalysis($result);
        $repository->save($snapshot);
    }
}
