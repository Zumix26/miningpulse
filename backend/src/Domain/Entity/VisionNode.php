<?php

declare(strict_types=1);

namespace Domain\Entity;

use Domain\Enum\Status\DeviceStatus;
use Domain\Enum\Type\DeviceType;
use Domain\ValueObject\HardwareId;

final class VisionNode extends Device
{
    public function __construct(
        string $id,
        HardwareId $hardwareId,
        private(set) ?\DateTimeImmutable $lastCaptureAt = null,
        DeviceStatus $status = DeviceStatus::VERIFIED,
        ?\DateTimeImmutable $lastSeenAt = null,
    ) {
        parent::__construct($id, $hardwareId, $status, $lastSeenAt);
    }

    public function getType(): DeviceType
    {
        return DeviceType::VISION_NODE;
    }

    public function getLastCaptureAt(): ?\DateTimeImmutable
    {
        return $this->lastCaptureAt;
    }

    public function recordCapture(\DateTimeImmutable $at): void
    {
        $this->lastCaptureAt = $at;
    }
}
