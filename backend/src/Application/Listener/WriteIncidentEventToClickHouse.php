<?php

declare(strict_types=1);

namespace App\Listener;

use App\Query\GetIncidentEventsForAllTimeBySensorId;
use Domain\Events\IncidentDetected;
use Domain\Ports\AnalyticsWriterInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

final readonly class WriteIncidentEventToClickHouse
{
    public function __construct(private AnalyticsWriterInterface $analytics) {}

    public function handle(IncidentDetected $event): void
    {
        if ($event->incidentEvent === null) {
            return;
        }

        try {
            $this->analytics->writeIncidentEvent($event->incidentEvent);
            Cache::forget(GetIncidentEventsForAllTimeBySensorId::CACHE_KEY_PREFIX.$event->sensorNodeId);
        } catch (\Throwable $e) {
            Log::error('Failed to write incident event to ClickHouse', [
                'incident_event_id' => $event->incidentEventId,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
