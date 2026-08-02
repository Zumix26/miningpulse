<?php

declare(strict_types=1);

namespace App\DTO;

use Domain\Entity\VisionNode;
use Domain\Enum\Status\DeviceStatus;

final readonly class VisionNodeResponseDTO
{
    public function __construct(
        public string $id,
        public string $hardwareId,
        public DeviceStatus $status,
        public ?\DateTimeImmutable $lastCaptureAt,
    ) {}

    public static function fromDomain(VisionNode $visionNode): self
    {
        return new self(
            id: $visionNode->id,
            hardwareId: $visionNode->hardwareId->value,
            status: $visionNode->status,
            lastCaptureAt: $visionNode->getLastCaptureAt(),
        );
    }
}
