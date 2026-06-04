<?php

declare(strict_types=1);

namespace App\Handler;

use App\Command\PlaceDeviceCommand;
use Doctrine\ORM\EntityManagerInterface;
use Domain\Ports\DeviceRepositoryInterface;

final readonly class PlaceDeviceHandler
{
    public function __construct(
        private DeviceRepositoryInterface $repository,
        private EntityManagerInterface $entityManager,
    ) {}

    public function handle(PlaceDeviceCommand $command): void
    {
        $this->entityManager->wrapInTransaction(function () use ($command): void {
            $device = $this->repository->findByIdForUpdate($command->deviceId);

            if ($device === null) {
                throw new \DomainException("Device '{$command->deviceId}' not found.");
            }

            if ($command->floorPlanId === null) {
                $device->removeFromPlan();
            } else {
                if ($command->xCoord === null || $command->yCoord === null) {
                    throw new \DomainException('Coordinates are required when placing a device on a floor plan.');
                }
                $device->placeOnPlan($command->floorPlanId, $command->xCoord, $command->yCoord);
            }

            $this->repository->save($device);
        });
    }
}
