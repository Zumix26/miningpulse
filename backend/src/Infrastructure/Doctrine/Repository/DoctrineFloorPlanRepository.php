<?php

declare(strict_types=1);

namespace Infrastructure\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\FloorPlan;
use Domain\Ports\FloorPlanRepositoryInterface;
use Symfony\Component\Uid\Uuid;

final readonly class DoctrineFloorPlanRepository implements FloorPlanRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(FloorPlan $floorPlan): void
    {
        $this->entityManager->persist($floorPlan);
        $this->entityManager->flush();
    }

    public function findById(string $id): ?FloorPlan
    {
        return $this->entityManager->find(FloorPlan::class, $id);
    }

    public function delete(FloorPlan $floorPlan): void
    {
        $this->entityManager->remove($floorPlan);
        $this->entityManager->flush();
    }

    public function nextIdentity(): string
    {
        return Uuid::v7()->toRfc4122();
    }
}
