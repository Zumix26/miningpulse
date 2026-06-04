<?php

declare(strict_types=1);

namespace App\DTO;

use Domain\Entity\PhotoTrap;
use Domain\Enum\Status\DeviceStatus;

final readonly class PhotoTrapResponseDTO
{
    public function __construct(
        public string $id,
        public string $hardwareId,
        public DeviceStatus $status,
        public ?\DateTimeImmutable $lastPhotoAt,
    ) {}

    public static function fromDomain(PhotoTrap $photoTrap): self
    {
        return new self(
            id: $photoTrap->id,
            hardwareId: $photoTrap->hardwareId->value,
            status: $photoTrap->status,
            lastPhotoAt: $photoTrap->getLastPhotoAt(),
        );
    }
}
