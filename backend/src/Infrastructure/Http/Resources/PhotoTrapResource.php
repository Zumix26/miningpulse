<?php

declare(strict_types=1);

namespace Infrastructure\Http\Resources;

use App\DTO\PhotoTrapResponseDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PhotoTrapResponseDTO */
final class PhotoTrapResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'hardware_id' => $this->hardwareId,
            'connection_type' => $this->connectionType->value,
            'gateway_id' => $this->gatewayId,
            'status' => $this->status->value,
            'last_photo_at' => $this->lastPhotoAt?->format(\DateTimeInterface::ATOM),
        ];
    }
}
