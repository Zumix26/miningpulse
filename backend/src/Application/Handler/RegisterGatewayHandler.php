<?php

declare(strict_types=1);

namespace App\Handler;

use App\Command\RegisterGatewayCommand;
use Domain\Entity\Gateway;
use Domain\Ports\DeviceRepositoryInterface;
use Domain\ValueObject\HardwareId;

final readonly class RegisterGatewayHandler
{
    public function __construct(
        private DeviceRepositoryInterface $repository,
    ) {}

    public function handle(RegisterGatewayCommand $command): Gateway
    {
        $hardwareId = new HardwareId($command->hardwareId);

        if ($this->repository->findByHardwareId($hardwareId) !== null) {
            throw new \DomainException(
                "Device with hardware ID '{$command->hardwareId}' is already registered."
            );
        }

        $gateway = new Gateway(
            id: $this->repository->nextIdentity(),
            hardwareId: $hardwareId,
            secret: Gateway::generateSecret(),
        );

        $this->repository->save($gateway);

        return $gateway;
    }
}
