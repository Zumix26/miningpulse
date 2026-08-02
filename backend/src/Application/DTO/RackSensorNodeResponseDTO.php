<?php

declare(strict_types=1);

namespace App\DTO;

use Domain\Entity\RackSensorNode;
use Domain\Enum\Status\DeviceStatus;

final readonly class RackSensorNodeResponseDTO
{
    public function __construct(
        public string $id,
        public string $hardwareId,
        public DeviceStatus $status,
    ) {}

    public static function fromDomain(RackSensorNode $sensorNode): self
    {
        return new self(
            id: $sensorNode->id,
            hardwareId: $sensorNode->hardwareId->value,
            status: $sensorNode->status,
        );
    }
}
