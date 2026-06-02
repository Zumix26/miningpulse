<?php

declare(strict_types=1);

namespace App\Handler;

use Domain\Entity\PhotoTrap;
use Domain\Entity\TrapSnapshot;
use Domain\Events\TrapSnapshotReceived;
use Domain\Ports\DeviceRepositoryInterface;
use Domain\Ports\TrapSnapshotRepositoryInterface;
use Domain\ValueObject\HardwareId;

final readonly class RecordTrapSnapshotHandler
{
    public function __construct(
        private DeviceRepositoryInterface $deviceRepository,
        private TrapSnapshotRepositoryInterface $snapshotRepository,
    ) {}

    public function handle(
        string $hardwareId,
        string $filePath,
        int $fileSize,
        \DateTimeImmutable $capturedAt,
    ): void {
        $device = $this->deviceRepository->findByHardwareId(new HardwareId($hardwareId));

        if (! $device instanceof PhotoTrap) {
            throw new \DomainException("PhotoTrap with hardware ID '{$hardwareId}' not found.");
        }

        $snapshot = TrapSnapshot::create(
            id: $this->snapshotRepository->nextIdentity(),
            trapId: $device->id,
            filePath: $filePath,
            fileSize: $fileSize,
            capturedAt: $capturedAt,
        );

        $this->snapshotRepository->save($snapshot);

        $device->recordPhoto($capturedAt);
        $this->deviceRepository->save($device);

        event(new TrapSnapshotReceived(
            snapshotId: $snapshot->id,
            trapId: $device->id,
            trapHardwareId: $hardwareId,
            filePath: $filePath,
            capturedAt: $capturedAt,
        ));
    }
}
