<?php

declare(strict_types=1);

namespace App\DTO;

use Domain\Entity\MouseTrap;
use Domain\Enum\Status\DeviceStatus;

final readonly class MouseTrapResponseDTO
{
    public function __construct(
        public string $id,
        public string $hardwareId,
        public DeviceStatus $status,
    ) {}

    public static function fromDomain(MouseTrap $mouseTrap): self
    {
        return new self(
            id: $mouseTrap->id,
            hardwareId: $mouseTrap->hardwareId->value,
            status: $mouseTrap->status,
        );
    }
}
