<?php

declare(strict_types=1);

namespace Domain\Entity;

use Domain\Enum\Status\DeviceStatus;
use Domain\Enum\Type\DeviceType;
use Domain\ValueObject\HardwareId;

class Gateway extends Device
{
    public function __construct(
        string $id,
        HardwareId $hardwareId,
        DeviceStatus $status = DeviceStatus::VERIFIED,
        ?string $buildingId = null,
        ?\DateTimeImmutable $lastSeenAt = null,
    ) {
        parent::__construct($id, $hardwareId, $status, $buildingId, $lastSeenAt);
    }

    public function getType(): DeviceType
    {
        return DeviceType::GATEWAY;
    }
}
