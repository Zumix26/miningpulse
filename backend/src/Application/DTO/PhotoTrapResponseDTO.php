<?php

declare(strict_types=1);

namespace App\DTO;

use Domain\Entity\PhotoTrap;
use Domain\Enum\Status\DeviceStatus;
use Domain\Enum\Type\ConnectionType;

final readonly class PhotoTrapResponseDTO
{
    public function __construct(
        public string $id,
        public string $hardwareId,
        public ConnectionType $connectionType,
        public ?string $gatewayId,
        public DeviceStatus $status,
        public ?\DateTimeImmutable $lastPhotoAt,
    ) {}

    public static function fromDomain(PhotoTrap $photoTrap): self
    {
        return new self(
            id: $photoTrap->id,
            hardwareId: $photoTrap->hardwareId->value,
            connectionType: $photoTrap->getConnectionType(),
            gatewayId: $photoTrap->getGatewayId(),
            status: $photoTrap->status,
            lastPhotoAt: $photoTrap->getLastPhotoAt(),
        );
    }
}
