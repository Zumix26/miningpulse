<?php

declare(strict_types=1);

namespace Infrastructure\Http\Resources;

use Domain\Entity\RodentCatch;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

/**
 * @property RodentCatch $resource
 */
#[OA\Schema(
    schema: 'RodentCatchResource',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'trap_id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'caught_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'battery_level', type: 'integer', minimum: 0, maximum: 100),
        new OA\Property(property: 'rssi', type: 'integer', minimum: -120, maximum: 0),
        new OA\Property(property: 'signal_quality', type: 'string', enum: ['excellent', 'good', 'fair', 'poor', 'very_poor']),
        new OA\Property(property: 'has_weak_signal', type: 'boolean'),
        new OA\Property(property: 'metadata', type: 'object'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
    ]
)]
final class RodentCatchResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'trap_id' => $this->resource->trapId,
            'caught_at' => $this->resource->caughtAt->format(\DateTimeInterface::ATOM),
            'battery_level' => $this->resource->batteryLevel,
            'rssi' => $this->resource->rssi,
            'signal_quality' => $this->resource->signalQuality(),
            'has_weak_signal' => $this->resource->hasWeakSignal(),
            'metadata' => $this->resource->metadata,
            'created_at' => $this->resource->createdAt?->format(\DateTimeInterface::ATOM),
        ];
    }
}
