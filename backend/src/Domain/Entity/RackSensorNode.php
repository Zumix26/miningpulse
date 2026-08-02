<?php

declare(strict_types=1);

namespace Domain\Entity;

use Domain\Enum\Status\DeviceStatus;
use Domain\Enum\Type\DeviceType;
use Domain\ValueObject\HardwareId;

final class RackSensorNode extends Device
{
    public function __construct(
        string $id,
        HardwareId $hardwareId,
        DeviceStatus $status = DeviceStatus::VERIFIED,
        ?\DateTimeImmutable $lastSeenAt = null,
    ) {
        parent::__construct($id, $hardwareId, $status, $lastSeenAt);
    }

    public function getType(): DeviceType
    {
        return DeviceType::RACK_SENSOR_NODE;
    }
}
