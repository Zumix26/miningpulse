<?php

declare(strict_types=1);

namespace App\Listener;

use Domain\Events\TrapSnapshotReceived;
use Infrastructure\Jobs\AnalyzeInsectCountJob;

final class DispatchInsectAnalysis
{
    public function handle(TrapSnapshotReceived $event): void
    {
        AnalyzeInsectCountJob::dispatch($event->snapshotId, $event->filePath);
    }
}
