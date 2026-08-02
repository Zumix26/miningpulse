<?php

declare(strict_types=1);

namespace App\Query;

use App\DTO\RackSensorNodeResponseDTO;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityManagerInterface;
use Domain\Enum\Status\DeviceStatus;

final readonly class GetRackSensorNodeList
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    /**
     * @return RackSensorNodeResponseDTO[]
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
                d.last_seen_at
            FROM devices d
            INNER JOIN rack_sensor_nodes rsn ON rsn.id = d.id
            ORDER BY d.created_at DESC
        ';

        $rows = $this->entityManager->getConnection()->fetchAllAssociative($sql);

        return array_map(
            fn (array $row): RackSensorNodeResponseDTO => new RackSensorNodeResponseDTO(
                id: $row['id'],
                hardwareId: $row['hardware_id'],
                status: DeviceStatus::from($row['status']),
            ),
            $rows,
        );
    }
}
