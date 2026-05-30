<?php

declare(strict_types=1);

namespace App\DTO;

use Domain\Entity\Gateway;
use Domain\Enum\Status\DeviceStatus;

final readonly class GatewayResponseDTO
{
    public function __construct(
        public string $id,
        public string $hardwareId,
        public DeviceStatus $status,
        public ?string $buildingId = null,
        public ?\DateTimeImmutable $lastSeenAt = null,
    ) {}

    public static function fromDomain(Gateway $gateway): self
    {
        return new self(
            id: $gateway->id,
            hardwareId: $gateway->hardwareId->value,
            status: $gateway->status,
            buildingId: $gateway->buildingId,
            lastSeenAt: $gateway->lastSeenAt,
        );
    }
}
