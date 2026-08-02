<?php

declare(strict_types=1);

namespace App\Handler;

use App\Command\RegisterVisionNodeCommand;
use Domain\Entity\VisionNode;
use Domain\Ports\DeviceRepositoryInterface;
use Domain\ValueObject\HardwareId;

final readonly class RegisterVisionNodeHandler
{
    public function __construct(
        private DeviceRepositoryInterface $repository,
    ) {}

    public function handle(RegisterVisionNodeCommand $command): VisionNode
    {
        $hardwareId = new HardwareId($command->hardwareId);

        if ($this->repository->findByHardwareId($hardwareId) !== null) {
            throw new \DomainException(
                "Device with hardware ID '{$command->hardwareId}' is already registered."
            );
        }

        $visionNode = new VisionNode(
            id: $this->repository->nextIdentity(),
            hardwareId: $hardwareId,
        );

        $this->repository->save($visionNode);

        return $visionNode;
    }
}
