<?php

declare(strict_types=1);

namespace Infrastructure\Http\Resources;

use Domain\Entity\TrapSnapshot;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property TrapSnapshot $resource
 */
final class TrapSnapshotResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'trap_id' => $this->resource->trapId,
            'photo_url' => url("/api/v1/trap-snapshots/{$this->resource->id}/image"),
            'file_size' => $this->resource->fileSize,
            'captured_at' => $this->resource->capturedAt->format(\DateTimeInterface::ATOM),
            'insect_count' => $this->resource->insectCount(),
            'created_at' => $this->resource->capturedAt->format(\DateTimeInterface::ATOM),
        ];
    }
}
