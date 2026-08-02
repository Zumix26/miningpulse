<?php

declare(strict_types=1);

namespace Infrastructure\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\RackLayout;
use Domain\Ports\RackLayoutRepositoryInterface;
use Symfony\Component\Uid\Uuid;

final readonly class DoctrineRackLayoutRepository implements RackLayoutRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(RackLayout $rackLayout): void
    {
        $this->entityManager->persist($rackLayout);
        $this->entityManager->flush();
    }

    public function findById(string $id): ?RackLayout
    {
        return $this->entityManager->find(RackLayout::class, $id);
    }

    public function delete(RackLayout $rackLayout): void
    {
        $this->entityManager->remove($rackLayout);
        $this->entityManager->flush();
    }

    public function nextIdentity(): string
    {
        return Uuid::v7()->toRfc4122();
    }
}
