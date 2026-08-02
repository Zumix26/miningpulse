<?php

declare(strict_types=1);

namespace App\Query;

use App\DTO\VisionNodeResponseDTO;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityManagerInterface;
use Domain\Enum\Status\DeviceStatus;

final readonly class GetVisionNodeList
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    /**
     * @return VisionNodeResponseDTO[]
     *
     * @throws Exception
     */
    public function execute(): array
    {
        $sql = '
            SELECT
                d.id,
                d.hardware_id,
                d.status,
                d.last_seen_at,
                vn.last_capture_at
            FROM devices d
            INNER JOIN vision_nodes vn ON vn.id = d.id
            ORDER BY d.created_at DESC
        ';

        $rows = $this->entityManager->getConnection()->fetchAllAssociative($sql);

        return array_map(
            fn (array $row): VisionNodeResponseDTO => new VisionNodeResponseDTO(
                id: $row['id'],
                hardwareId: $row['hardware_id'],
                status: DeviceStatus::from($row['status']),
                lastCaptureAt: $row['last_capture_at'] !== null
                    ? new \DateTimeImmutable($row['last_capture_at'])
                    : null,
            ),
            $rows,
        );
    }
}
