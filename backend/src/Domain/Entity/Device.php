<?php

declare(strict_types=1);

namespace Domain\Entity;

use Domain\Enum\Status\DeviceStatus;
use Domain\Enum\Type\DeviceType;
use Domain\ValueObject\HardwareId;

abstract class Device
{
    public function __construct(
        public private(set) string $id,
        public HardwareId $hardwareId,
        public DeviceStatus $status {
            get {
                return $this->status;
            }
        },
        public ?string $buildingId = null {
            get {
                return $this->buildingId;
            }
        },
        public ?\DateTimeImmutable $lastSeenAt = null {
            get {
                return $this->lastSeenAt;
            }
        },
    ) {}

    abstract public function getType(): DeviceType;

    public function assignToBuilding(string $buildingId): void
    {
        if ($this->status !== DeviceStatus::VERIFIED) {
            throw new \DomainException('Only a verified device can be assigned to a building.');
        }
        $this->buildingId = $buildingId;
        $this->status = DeviceStatus::ASSIGNED;
    }

    public function updateLastSeen(\DateTimeImmutable $time): void
    {
        $this->lastSeenAt = $time;
    }
}
