<?php

declare(strict_types=1);

namespace App\Handler;

use App\Command\RegisterMouseTrapCommand;
use Domain\Entity\MouseTrap;
use Domain\Enum\Type\ConnectionType;
use Domain\Ports\DeviceRepositoryInterface;
use Domain\ValueObject\ConnectionConfig;
use Domain\ValueObject\HardwareId;

final readonly class RegisterMouseTrapHandler
{
    public function __construct(
        private DeviceRepositoryInterface $repository,
    ) {}

    public function handle(RegisterMouseTrapCommand $command): MouseTrap
    {
        $hardwareId = new HardwareId($command->hardwareId);

        if ($this->repository->findByHardwareId($hardwareId) !== null) {
            throw new \DomainException(
                "Device with hardware ID '{$command->hardwareId}' is already registered."
            );
        }

        $mouseTrap = new MouseTrap(
            id: $this->repository->nextIdentity(),
            hardwareId: $hardwareId,
            connectionConfig: new ConnectionConfig(
                type: ConnectionType::from($command->connectionType),
                gatewayId: $command->gatewayId,
            ),
        );

        $this->repository->save($mouseTrap);

        return $mouseTrap;
    }
}
