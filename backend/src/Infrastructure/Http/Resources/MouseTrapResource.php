<?php

declare(strict_types=1);

namespace Infrastructure\Http\Resources;

use App\DTO\MouseTrapResponseDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin MouseTrapResponseDTO */
final class MouseTrapResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'hardware_id' => $this->hardwareId,
            'connection_type' => $this->connectionType->value,
            'gateway_id' => $this->gatewayId,
            'status' => $this->status->value,
        ];
    }
}
