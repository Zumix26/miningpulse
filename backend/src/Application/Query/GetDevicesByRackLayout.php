<?php

declare(strict_types=1);

namespace App\Query;

use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityManagerInterface;

final readonly class GetDevicesByRackLayout
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    /**
     * @return array<array{id: string, hardware_id: string, type: string, status: string, x_coord: float, y_coord: float}>
     *
     * @throws Exception
     */
    public function execute(string $rackLayoutId): array
    {
        $sql = '
            SELECT
                d.id,
                d.hardware_id,
                d.type,
                d.status,
                d.x_coord,
                d.y_coord
            FROM devices d
            WHERE d.rack_layout_id = :rackLayoutId
        ';

        $rows = $this->entityManager->getConnection()->fetchAllAssociative($sql, [
            'rackLayoutId' => $rackLayoutId,
        ]);

        return array_map(fn (array $row) => [
            'id' => $row['id'],
            'hardware_id' => $row['hardware_id'],
            'type' => $row['type'],
            'status' => $row['status'],
            'x_coord' => $row['x_coord'] !== null ? (float) $row['x_coord'] : null,
            'y_coord' => $row['y_coord'] !== null ? (float) $row['y_coord'] : null,
        ], $rows);
    }
}
