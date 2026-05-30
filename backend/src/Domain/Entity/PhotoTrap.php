<?php

declare(strict_types=1);

namespace Domain\Entity;

use Domain\Enum\Status\DeviceStatus;
use Domain\Enum\Type\ConnectionType;
use Domain\Enum\Type\DeviceType;
use Domain\ValueObject\ConnectionConfig;
use Domain\ValueObject\HardwareId;

final class PhotoTrap extends Device
{
    public function __construct(
        string $id,
        HardwareId $hardwareId,
        private(set) ConnectionConfig $connectionConfig,
        private(set) ?\DateTimeImmutable $lastPhotoAt = null,
        DeviceStatus $status = DeviceStatus::VERIFIED,
        ?string $buildingId = null,
        ?\DateTimeImmutable $lastSeenAt = null,
    ) {
        parent::__construct($id, $hardwareId, $status, $buildingId, $lastSeenAt);
    }

    public function getType(): DeviceType
    {
        return DeviceType::PHOTO_TRAP;
    }

    public function getConnectionType(): ConnectionType
    {
        return $this->connectionConfig->type;
    }

    public function getGatewayId(): ?string
    {
        return $this->connectionConfig->gatewayId;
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
