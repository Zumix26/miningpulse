<?php

declare(strict_types=1);

namespace Infrastructure\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\ORM\OptimisticLockException;
use Domain\Entity\TrapSnapshot;
use Domain\Ports\TrapSnapshotRepositoryInterface;
use Symfony\Component\Uid\Uuid;

final readonly class DoctrineTrapSnapshotRepository implements TrapSnapshotRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(TrapSnapshot $snapshot): void
    {
        $this->entityManager->persist($snapshot);
        $this->entityManager->flush();
    }

    /**
     * @throws OptimisticLockException
     * @throws ORMException
     */
    public function findById(string $id): ?TrapSnapshot
    {
        return $this->entityManager->find(TrapSnapshot::class, $id);
    }

    public function nextIdentity(): string
    {
        return Uuid::v7()->toRfc4122();
    }
}
