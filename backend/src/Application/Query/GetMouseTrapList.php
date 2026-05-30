<?php

declare(strict_types=1);

namespace App\Query;

use App\DTO\MouseTrapResponseDTO;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityManagerInterface;
use Domain\Enum\Status\DeviceStatus;
use Domain\Enum\Type\ConnectionType;

final readonly class GetMouseTrapList
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    /**
     * @return MouseTrapResponseDTO[]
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
                mt.connection_type,
                mt.gateway_id
            FROM devices d
            INNER JOIN mouse_traps mt ON mt.id = d.id
            ORDER BY d.created_at DESC
        ';

        $rows = $this->entityManager->getConnection()->fetchAllAssociative($sql);

        return array_map(
            fn (array $row): MouseTrapResponseDTO => new MouseTrapResponseDTO(
                id: $row['id'],
                hardwareId: $row['hardware_id'],
                connectionType: ConnectionType::from($row['connection_type']),
                gatewayId: $row['gateway_id'],
                status: DeviceStatus::from($row['status']),
            ),
            $rows,
        );
    }
}
