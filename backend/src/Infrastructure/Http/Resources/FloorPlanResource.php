<?php

declare(strict_types=1);

namespace Infrastructure\Http\Resources;

use App\DTO\FloorPlanResponseDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin FloorPlanResponseDTO */
final class FloorPlanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'building_id' => $this->buildingId,
            'name' => $this->name,
            'image_url' => url("/api/v1/floor-plans/{$this->id}/image"),
            'created_at' => $this->createdAt->format(\DateTimeInterface::ATOM),
        ];
    }
}
