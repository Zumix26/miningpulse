<?php

declare(strict_types=1);

namespace App\DTO;

use Domain\Entity\MouseTrap;
use Domain\Enum\Status\DeviceStatus;
use Domain\Enum\Type\ConnectionType;

final readonly class MouseTrapResponseDTO
{
    public function __construct(
        public string $id,
        public string $hardwareId,
        public ConnectionType $connectionType,
        public ?string $gatewayId,
        public DeviceStatus $status,
    ) {}

    public static function fromDomain(MouseTrap $mouseTrap): self
    {
        return new self(
            id: $mouseTrap->id,
            hardwareId: $mouseTrap->hardwareId->value,
            connectionType: $mouseTrap->getConnectionType(),
            gatewayId: $mouseTrap->getGatewayId(),
            status: $mouseTrap->status,
        );
    }
}
