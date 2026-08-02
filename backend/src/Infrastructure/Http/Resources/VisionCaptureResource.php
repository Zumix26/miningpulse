<?php

declare(strict_types=1);

namespace Infrastructure\Http\Resources;

use Domain\Entity\VisionCapture;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property VisionCapture $resource
 */
final class VisionCaptureResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'vision_node_id' => $this->resource->visionNodeId,
            'photo_url' => url("/api/v1/vision-captures/{$this->resource->id}/image"),
            'file_size' => $this->resource->fileSize,
            'captured_at' => $this->resource->capturedAt->format(\DateTimeInterface::ATOM),
            'detection_type' => $this->resource->detectionType()?->value,
            'confidence' => $this->resource->confidence(),
            'created_at' => $this->resource->capturedAt->format(\DateTimeInterface::ATOM),
        ];
    }
}
