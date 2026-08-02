<?php

declare(strict_types=1);

namespace Infrastructure\Http\Resources;

use App\DTO\GatewayResponseDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin GatewayResponseDTO */
final class GatewayResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'hardware_id' => $this->hardwareId,
            'status' => $this->status->value,
            'last_seen_at' => $this->lastSeenAt?->format(\DateTimeInterface::ATOM),
            'secret' => $this->when($this->secret !== null, fn () => $this->secret),
        ];
    }
}
