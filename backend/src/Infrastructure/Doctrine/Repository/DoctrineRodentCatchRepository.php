<?php

declare(strict_types=1);

namespace Infrastructure\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\RodentCatch;
use Domain\Ports\RodentCatchRepositoryInterface;
use Symfony\Component\Uid\Uuid;

final readonly class DoctrineRodentCatchRepository implements RodentCatchRepositoryInterface
{
    public function __construct(private EntityManagerInterface $entityManager) {}

    public function save(RodentCatch $catch): void
    {
        $this->entityManager->persist($catch);
        $this->entityManager->flush();
    }

    public function findById(string $id): ?RodentCatch
    {
        return $this->entityManager->find(RodentCatch::class, $id);
    }

    public function findByTrapId(string $trapId): array
    {
        return $this->entityManager
            ->createQueryBuilder()
            ->select('r')
            ->from(RodentCatch::class, 'r')
            ->where('r.trapId = :trapId')
            ->setParameter('trapId', $trapId)
            ->orderBy('r.caughtAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function nextIdentity(): string
    {
        return Uuid::v7()->toRfc4122();
    }
}
