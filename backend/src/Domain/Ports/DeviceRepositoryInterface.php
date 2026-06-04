<?php

declare(strict_types=1);

namespace Domain\Ports;

use Domain\Entity\Device;
use Domain\ValueObject\HardwareId;

interface DeviceRepositoryInterface
{
    public function save(Device $device): void;

    public function findByHardwareId(HardwareId $hardwareId): ?Device;

    public function findById(string $id): ?Device;

    public function findByIdForUpdate(string $id): ?Device;

    public function nextIdentity(): string;
}
