<?php

declare(strict_types=1);

namespace Infrastructure\Http\Resources;

use App\DTO\VisionNodeResponseDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin VisionNodeResponseDTO */
final class VisionNodeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'hardware_id' => $this->hardwareId,
            'status' => $this->status->value,
            'last_capture_at' => $this->lastCaptureAt?->format(\DateTimeInterface::ATOM),
        ];
    }
}
