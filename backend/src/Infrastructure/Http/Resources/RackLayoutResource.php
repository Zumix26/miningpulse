<?php

declare(strict_types=1);

namespace Infrastructure\Http\Resources;

use App\DTO\RackLayoutResponseDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin RackLayoutResponseDTO */
final class RackLayoutResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'facility_id' => $this->facilityId,
            'name' => $this->name,
            'image_url' => url("/api/v1/rack-layouts/{$this->id}/image"),
            'created_at' => $this->createdAt->format(\DateTimeInterface::ATOM),
        ];
    }
}
