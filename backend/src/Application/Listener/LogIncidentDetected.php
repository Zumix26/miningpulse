<?php

declare(strict_types=1);

namespace App\Listener;

use Domain\Events\IncidentDetected;
use Psr\Log\LoggerInterface;

final readonly class LogIncidentDetected
{
    public function __construct(private LoggerInterface $logger) {}

    public function handle(IncidentDetected $event): void
    {
        $this->logger->info('Incident detected', [
            'sensor_node_id' => $event->sensorNodeId,
            'sensor_node_name' => $event->sensorNodeName,
            'incident_event_id' => $event->incidentEventId,
            'incident_type' => $event->incidentType->value,
            'battery_level' => $event->batteryLevel,
            'detected_at' => $event->detectedAt,
        ]);
    }
}
