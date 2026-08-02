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
        public ?\DateTimeImmutable $lastSeenAt = null {
            get {
                return $this->lastSeenAt;
            }
        },
        public ?string $rackLayoutId = null,
        public ?float $xCoord = null,
        public ?float $yCoord = null,
    ) {}

    abstract public function getType(): DeviceType;

    public function placeInRackLayout(string $rackLayoutId, float $x, float $y): void
    {
        $this->rackLayoutId = $rackLayoutId;
        $this->xCoord = $x;
        $this->yCoord = $y;
    }

    public function removeFromRackLayout(): void
    {
        $this->rackLayoutId = null;
        $this->xCoord = null;
        $this->yCoord = null;
    }

    public function updateLastSeen(\DateTimeImmutable $time): void
    {
        $this->lastSeenAt = $time;
    }
}
