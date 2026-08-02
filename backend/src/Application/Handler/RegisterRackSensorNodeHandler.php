<?php

declare(strict_types=1);

namespace App\Handler;

use App\Command\RegisterRackSensorNodeCommand;
use Domain\Entity\RackSensorNode;
use Domain\Ports\DeviceRepositoryInterface;
use Domain\ValueObject\HardwareId;

final readonly class RegisterRackSensorNodeHandler
{
    public function __construct(
        private DeviceRepositoryInterface $repository,
    ) {}

    public function handle(RegisterRackSensorNodeCommand $command): RackSensorNode
    {
        $hardwareId = new HardwareId($command->hardwareId);

        if ($this->repository->findByHardwareId($hardwareId) !== null) {
            throw new \DomainException(
                "Device with hardware ID '{$command->hardwareId}' is already registered."
            );
        }

        $sensorNode = new RackSensorNode(
            id: $this->repository->nextIdentity(),
            hardwareId: $hardwareId,
        );

        $this->repository->save($sensorNode);

        return $sensorNode;
    }
}
