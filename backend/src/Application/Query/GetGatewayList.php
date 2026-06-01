<?php

declare(strict_types=1);

namespace App\Query;

use App\DTO\GatewayResponseDTO;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityManagerInterface;
use Domain\Enum\Status\DeviceStatus;

final readonly class GetGatewayList
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    /**
     * @return GatewayResponseDTO[]
     *
     * @throws Exception
     * @throws \DateMalformedStringException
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
                d.created_at
            FROM devices d
            INNER JOIN gateways g ON g.id = d.id
            ORDER BY d.created_at DESC
        ';

        $rows = $this->entityManager->getConnection()->fetchAllAssociative($sql);

        return array_map(
            fn (array $row): GatewayResponseDTO => new GatewayResponseDTO(
                id: $row['id'],
                hardwareId: $row['hardware_id'],
                status: DeviceStatus::from($row['status']),
                buildingId: $row['building_id'],
                lastSeenAt: $row['last_seen_at'] !== null
                    ? new \DateTimeImmutable($row['last_seen_at'])
                    : null,
            ),
            $rows,
        );
    }
}
