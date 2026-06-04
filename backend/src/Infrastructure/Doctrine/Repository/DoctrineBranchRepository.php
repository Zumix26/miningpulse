<?php

declare(strict_types=1);

namespace Infrastructure\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\Branch;
use Domain\Ports\BranchRepositoryInterface;
use Symfony\Component\Uid\Uuid;

final readonly class DoctrineBranchRepository implements BranchRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Branch $branch): void
    {
        $this->entityManager->persist($branch);
        $this->entityManager->flush();
    }

    public function findById(string $id): ?Branch
    {
        return $this->entityManager->find(Branch::class, $id);
    }

    public function delete(Branch $branch): void
    {
        $this->entityManager->remove($branch);
        $this->entityManager->flush();
    }

    public function nextIdentity(): string
    {
        return Uuid::v7()->toRfc4122();
    }
}
