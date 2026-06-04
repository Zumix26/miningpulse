<?php

declare(strict_types=1);

namespace App\Listener;

use App\Query\GetRodentCatchesForAllTimeByTrapId;
use Domain\Events\RodentCaught;
use Domain\Ports\AnalyticsWriterInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

final readonly class WriteRodentCatchToClickHouse
{
    public function __construct(private AnalyticsWriterInterface $analytics) {}

    public function handle(RodentCaught $event): void
    {
        if ($event->rodentCatch === null) {
            return;
        }

        try {
            $this->analytics->writeRodentCatch($event->rodentCatch);
            Cache::forget(GetRodentCatchesForAllTimeByTrapId::CACHE_KEY_PREFIX . $event->trapId);
        } catch (\Throwable $e) {
            Log::error('Failed to write rodent catch to ClickHouse', [
                'rodent_catch_id' => $event->rodentCatchId,
                'error'           => $e->getMessage(),
            ]);
        }
    }
}
