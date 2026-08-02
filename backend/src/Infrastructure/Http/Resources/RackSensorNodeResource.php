<?php

declare(strict_types=1);

namespace Infrastructure\Http\Resources;

use App\DTO\RackSensorNodeResponseDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin RackSensorNodeResponseDTO */
final class RackSensorNodeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'hardware_id' => $this->hardwareId,
            'status' => $this->status->value,
        ];
    }
}
