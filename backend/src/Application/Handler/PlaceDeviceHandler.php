<?php

declare(strict_types=1);

namespace App\Handler;

use App\Command\PlaceDeviceCommand;
use Domain\Ports\DeviceRepositoryInterface;

final readonly class PlaceDeviceHandler
{
    public function __construct(
        private DeviceRepositoryInterface $repository,
    ) {}

    public function handle(PlaceDeviceCommand $command): void
    {
        $device = $this->repository->findById($command->deviceId);

        if ($device === null) {
            throw new \DomainException("Device '{$command->deviceId}' not found.");
        }

        if ($command->floorPlanId === null) {
            $device->removeFromPlan();
        } else {
            $device->placeOnPlan($command->floorPlanId, $command->xCoord, $command->yCoord);
        }

        $this->repository->save($device);
    }
}
