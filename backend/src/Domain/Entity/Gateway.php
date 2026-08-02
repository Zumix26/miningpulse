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
        public private(set) string $secret,
        DeviceStatus $status = DeviceStatus::VERIFIED,
        ?\DateTimeImmutable $lastSeenAt = null,
    ) {
        parent::__construct($id, $hardwareId, $status, $lastSeenAt);
    }

    public function getType(): DeviceType
    {
        return DeviceType::GATEWAY;
    }

    public static function generateSecret(): string
    {
        return bin2hex(random_bytes(32));
    }
}
