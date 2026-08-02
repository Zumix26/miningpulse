<?php

declare(strict_types=1);

namespace Infrastructure\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\Facility;
use Domain\Ports\FacilityRepositoryInterface;
use Symfony\Component\Uid\Uuid;

final readonly class DoctrineFacilityRepository implements FacilityRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Facility $facility): void
    {
        $this->entityManager->persist($facility);
        $this->entityManager->flush();
    }

    public function findById(string $id): ?Facility
    {
        return $this->entityManager->find(Facility::class, $id);
    }

    public function delete(Facility $facility): void
    {
        $this->entityManager->remove($facility);
        $this->entityManager->flush();
    }

    public function nextIdentity(): string
    {
        return Uuid::v7()->toRfc4122();
    }
}
