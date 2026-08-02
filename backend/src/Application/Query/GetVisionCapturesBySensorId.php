<?php

declare(strict_types=1);

namespace App\Query;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\VisionCapture;

final readonly class GetVisionCapturesBySensorId
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    /**
     * @return VisionCapture[]
     */
    public function execute(string $sensorId): array
    {
        return $this->entityManager
            ->createQueryBuilder()
            ->select('s')
            ->from(VisionCapture::class, 's')
            ->where('s.visionNodeId = :visionNodeId')
            ->setParameter('visionNodeId', $sensorId)
            ->orderBy('s.capturedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
