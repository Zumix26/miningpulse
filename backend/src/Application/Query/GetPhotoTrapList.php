<?php

declare(strict_types=1);

namespace App\Query;

use App\DTO\PhotoTrapResponseDTO;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityManagerInterface;
use Domain\Enum\Status\DeviceStatus;
use Domain\Enum\Type\ConnectionType;

final readonly class GetPhotoTrapList
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    /**
     * @return PhotoTrapResponseDTO[]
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
                d.building_id,
                d.last_seen_at,
                pt.connection_type,
                pt.gateway_id,
                pt.last_photo_at
            FROM devices d
            INNER JOIN photo_traps pt ON pt.id = d.id
            ORDER BY d.created_at DESC
        ';

        $rows = $this->entityManager->getConnection()->fetchAllAssociative($sql);

        return array_map(
            fn (array $row): PhotoTrapResponseDTO => new PhotoTrapResponseDTO(
                id: $row['id'],
                hardwareId: $row['hardware_id'],
                connectionType: ConnectionType::from($row['connection_type']),
                gatewayId: $row['gateway_id'],
                status: DeviceStatus::from($row['status']),
                lastPhotoAt: $row['last_photo_at'] !== null
                    ? new \DateTimeImmutable($row['last_photo_at'])
                    : null,
            ),
            $rows,
        );
    }
}
