<?php

declare(strict_types=1);

namespace Infrastructure\Http\Resources;

use Domain\Entity\IncidentEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

/**
 * @property IncidentEvent $resource
 */
#[OA\Schema(
    schema: 'IncidentEventResource',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'sensor_node_id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'type', type: 'string', enum: ['overheat', 'smoke', 'intrusion']),
        new OA\Property(property: 'detected_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'battery_level', type: 'integer', minimum: 0, maximum: 100),
        new OA\Property(property: 'rssi', type: 'integer', minimum: -120, maximum: 0),
        new OA\Property(property: 'confirmation_status', type: 'string', enum: ['pending', 'confirmed', 'false_positive', 'resolved']),
        new OA\Property(property: 'vision_capture_id', type: 'string', format: 'uuid', nullable: true),
        new OA\Property(property: 'signal_quality', type: 'string', enum: ['excellent', 'good', 'fair', 'poor', 'very_poor']),
        new OA\Property(property: 'has_weak_signal', type: 'boolean'),
        new OA\Property(property: 'metadata', type: 'object'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
    ]
)]
final class IncidentEventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'sensor_node_id' => $this->resource->sensorNodeId,
            'type' => $this->resource->type->value,
            'detected_at' => $this->resource->detectedAt->format(\DateTimeInterface::ATOM),
            'battery_level' => $this->resource->batteryLevel,
            'rssi' => $this->resource->rssi,
            'confirmation_status' => $this->resource->confirmationStatus->value,
            'vision_capture_id' => $this->resource->visionCaptureId,
            'signal_quality' => $this->resource->signalQuality(),
            'has_weak_signal' => $this->resource->hasWeakSignal(),
            'metadata' => $this->resource->metadata,
            'created_at' => $this->resource->createdAt?->format(\DateTimeInterface::ATOM),
        ];
    }
}
