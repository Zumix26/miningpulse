<?php

declare(strict_types=1);

namespace App\Handler;

use App\Command\RegisterRodentCatchCommand;
use Domain\Entity\MouseTrap;
use Domain\Entity\RodentCatch;
use Domain\Events\RodentCaught;
use Domain\Ports\DeviceRepositoryInterface;
use Domain\Ports\RodentCatchRepositoryInterface;

final readonly class RegisterRodentCatchHandler
{
    public function __construct(
        private DeviceRepositoryInterface $deviceRepository,
        private RodentCatchRepositoryInterface $catchRepository,
    ) {}

    public function handle(RegisterRodentCatchCommand $command): RodentCatch
    {
        $device = $this->deviceRepository->findById($command->trapId);

        if (! $device instanceof MouseTrap) {
            throw new \DomainException("MouseTrap '{$command->trapId}' not found.");
        }

        $caughtAt = (new \DateTimeImmutable())->setTimestamp($command->timestamp);

        $catch = RodentCatch::create(
            id: $this->catchRepository->nextIdentity(),
            trapId: $command->trapId,
            caughtAt: $caughtAt,
            batteryLevel: $command->batteryLevel,
            rssi: $command->rssi,
            createdAt: new \DateTimeImmutable(),
            metadata: $command->metadata,
        );

        $this->catchRepository->save($catch);

        event(new RodentCaught(
            trapId: $device->id,
            rodentCatchId: $catch->id,
            trapName: $device->hardwareId->value,
            gatewayId: $device->getGatewayId() ?? '',
            batteryLevel: $command->batteryLevel,
            totalCatches: 0,
            caughtAt: $caughtAt->format(\DateTimeInterface::ATOM),
            rodentCatch: $catch,
        ));

        return $catch;
    }
}
