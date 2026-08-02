<?php

declare(strict_types=1);

namespace Infrastructure\ClickHouse;

use Domain\Entity\IncidentEvent;
use Domain\Entity\VisionCapture;
use Domain\Ports\AnalyticsWriterInterface;

final readonly class ClickHouseAnalyticsService implements AnalyticsWriterInterface
{
    public function __construct(private ClickHouseClient $client) {}

    public function writeIncidentEvent(IncidentEvent $incident): void
    {
        $this->client->insert('incident_events', [
            'id' => $incident->id,
            'sensor_node_id' => $incident->sensorNodeId,
            'type' => $incident->type->value,
            'detected_at' => $incident->detectedAt->format('Y-m-d H:i:s'),
            'battery_level' => $incident->batteryLevel,
            'rssi' => $incident->rssi,
            'confirmation_status' => $incident->confirmationStatus->value,
        ]);
    }

    public function writeVisionCapture(VisionCapture $capture): void
    {
        $detectionType = $capture->detectionType();

        $this->client->insert('vision_captures', [
            'id' => $capture->id,
            'vision_node_id' => $capture->visionNodeId,
            'file_path' => $capture->filePath,
            'file_size' => $capture->fileSize,
            'captured_at' => $capture->capturedAt->format('Y-m-d H:i:s'),
            'detection_type' => $detectionType === null ? '' : $detectionType->value,
            'confidence' => $capture->confidence() ?? 0,
        ]);
    }
}
