<?php

declare(strict_types=1);

namespace Domain\Entity;

use Domain\Enum\Status\DeviceStatus;
use Domain\Enum\Type\DeviceType;
use Domain\ValueObject\HardwareId;

final class PhotoTrap extends Device
{
    public function __construct(
        string $id,
        HardwareId $hardwareId,
        private(set) ?\DateTimeImmutable $lastPhotoAt = null,
        DeviceStatus $status = DeviceStatus::VERIFIED,
        ?\DateTimeImmutable $lastSeenAt = null,
    ) {
        parent::__construct($id, $hardwareId, $status, $lastSeenAt);
    }

    public function getType(): DeviceType
    {
        return DeviceType::PHOTO_TRAP;
    }

    public function getLastPhotoAt(): ?\DateTimeImmutable
    {
        return $this->lastPhotoAt;
    }

    public function recordPhoto(\DateTimeImmutable $at): void
    {
        $this->lastPhotoAt = $at;
    }
}
