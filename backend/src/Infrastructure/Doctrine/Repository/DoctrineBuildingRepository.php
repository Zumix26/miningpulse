<?php

declare(strict_types=1);

namespace Infrastructure\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\Building;
use Domain\Ports\BuildingRepositoryInterface;
use Symfony\Component\Uid\Uuid;

final readonly class DoctrineBuildingRepository implements BuildingRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Building $building): void
    {
        $this->entityManager->persist($building);
        $this->entityManager->flush();
    }

    public function findById(string $id): ?Building
    {
        return $this->entityManager->find(Building::class, $id);
    }

    public function delete(Building $building): void
    {
        $this->entityManager->remove($building);
        $this->entityManager->flush();
    }

    public function nextIdentity(): string
    {
        return Uuid::v7()->toRfc4122();
    }
}
