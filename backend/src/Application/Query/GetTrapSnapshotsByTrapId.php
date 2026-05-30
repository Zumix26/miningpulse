<?php

declare(strict_types=1);

namespace App\Query;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\TrapSnapshot;

final readonly class GetTrapSnapshotsByTrapId
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    /**
     * @return TrapSnapshot[]
     */
    public function execute(string $trapId): array
    {
        return $this->entityManager
            ->createQueryBuilder()
            ->select('s')
            ->from(TrapSnapshot::class, 's')
            ->where('s.trapId = :trapId')
            ->setParameter('trapId', $trapId)
            ->orderBy('s.capturedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
