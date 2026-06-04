<?php

declare(strict_types=1);

namespace Infrastructure\Doctrine\Repository;

use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\Device;
use Domain\Ports\DeviceRepositoryInterface;
use Domain\ValueObject\HardwareId;
use Symfony\Component\Uid\Uuid;

final readonly class DoctrineDeviceRepository implements DeviceRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Device $device): void
    {
        $this->entityManager->persist($device);
        $this->entityManager->flush();
    }

    public function findByHardwareId(HardwareId $hardwareId): ?Device
    {
        $result = $this->entityManager
            ->createQueryBuilder()
            ->select('d')
            ->from(Device::class, 'd')
            ->where('d.hardwareId.value = :hardwareId')
            ->setParameter('hardwareId', $hardwareId->value)
            ->getQuery()
            ->getOneOrNullResult();

        return $result instanceof Device ? $result : null;
    }

    public function findById(string $id): ?Device
    {
        return $this->entityManager->find(Device::class, $id);
    }

    public function findByIdForUpdate(string $id): ?Device
    {
        return $this->entityManager->find(Device::class, $id, LockMode::PESSIMISTIC_WRITE);
    }

    public function nextIdentity(): string
    {
        return Uuid::v7()->toRfc4122();
    }
}
