<?php

declare(strict_types=1);

namespace Infrastructure\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\Site;
use Domain\Ports\SiteRepositoryInterface;
use Symfony\Component\Uid\Uuid;

final readonly class DoctrineSiteRepository implements SiteRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Site $site): void
    {
        $this->entityManager->persist($site);
        $this->entityManager->flush();
    }

    public function findById(string $id): ?Site
    {
        return $this->entityManager->find(Site::class, $id);
    }

    public function delete(Site $site): void
    {
        $this->entityManager->remove($site);
        $this->entityManager->flush();
    }

    public function nextIdentity(): string
    {
        return Uuid::v7()->toRfc4122();
    }
}
