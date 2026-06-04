<?php

declare(strict_types=1);

namespace App\Handler;

use App\Command\RegisterPhotoTrapCommand;
use Domain\Entity\PhotoTrap;
use Domain\Ports\DeviceRepositoryInterface;
use Domain\ValueObject\HardwareId;

final readonly class RegisterPhotoTrapHandler
{
    public function __construct(
        private DeviceRepositoryInterface $repository,
    ) {}

    public function handle(RegisterPhotoTrapCommand $command): PhotoTrap
    {
        $hardwareId = new HardwareId($command->hardwareId);

        if ($this->repository->findByHardwareId($hardwareId) !== null) {
            throw new \DomainException(
                "Device with hardware ID '{$command->hardwareId}' is already registered."
            );
        }

        $photoTrap = new PhotoTrap(
            id: $this->repository->nextIdentity(),
            hardwareId: $hardwareId,
        );

        $this->repository->save($photoTrap);

        return $photoTrap;
    }
}
