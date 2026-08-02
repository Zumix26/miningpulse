<?php

declare(strict_types=1);

namespace Infrastructure\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\IncidentEvent;
use Domain\Ports\IncidentEventRepositoryInterface;
use Symfony\Component\Uid\Uuid;

final readonly class DoctrineIncidentEventRepository implements IncidentEventRepositoryInterface
{
    public function __construct(private EntityManagerInterface $entityManager) {}

    public function save(IncidentEvent $incident): void
    {
        $this->entityManager->persist($incident);
        $this->entityManager->flush();
    }

    public function findById(string $id): ?IncidentEvent
    {
        return $this->entityManager->find(IncidentEvent::class, $id);
    }

    public function findBySensorNodeId(string $sensorNodeId): array
    {
        return $this->entityManager
            ->createQueryBuilder()
            ->select('i')
            ->from(IncidentEvent::class, 'i')
            ->where('i.sensorNodeId = :sensorNodeId')
            ->setParameter('sensorNodeId', $sensorNodeId)
            ->orderBy('i.detectedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function nextIdentity(): string
    {
        return Uuid::v7()->toRfc4122();
    }
}
