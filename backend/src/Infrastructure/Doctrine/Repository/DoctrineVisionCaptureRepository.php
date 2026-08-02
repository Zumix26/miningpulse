<?php

declare(strict_types=1);

namespace Infrastructure\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\ORM\OptimisticLockException;
use Domain\Entity\VisionCapture;
use Domain\Ports\VisionCaptureRepositoryInterface;
use Symfony\Component\Uid\Uuid;

final readonly class DoctrineVisionCaptureRepository implements VisionCaptureRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(VisionCapture $capture): void
    {
        $this->entityManager->persist($capture);
        $this->entityManager->flush();
    }

    /**
     * @throws OptimisticLockException
     * @throws ORMException
     */
    public function findById(string $id): ?VisionCapture
    {
        return $this->entityManager->find(VisionCapture::class, $id);
    }

    public function nextIdentity(): string
    {
        return Uuid::v7()->toRfc4122();
    }
}
