<?php

declare(strict_types=1);

namespace App\Query;

use App\DTO\FloorPlanResponseDTO;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityManagerInterface;

final readonly class GetFloorPlansByBuilding
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    /**
     * @return FloorPlanResponseDTO[]
     *
     * @throws Exception|\DateMalformedStringException
     */
    public function execute(string $buildingId): array
    {
        $sql = '
            SELECT
                fp.id,
                fp.building_id,
                fp.name,
                fp.file_path,
                fp.created_at
            FROM floor_plans fp
            WHERE fp.building_id = :buildingId
            ORDER BY fp.created_at ASC
        ';

        $rows = $this->entityManager->getConnection()->fetchAllAssociative($sql, [
            'buildingId' => $buildingId,
        ]);

        return array_map(
            fn (array $row): FloorPlanResponseDTO => new FloorPlanResponseDTO(
                id: $row['id'],
                buildingId: $row['building_id'],
                name: $row['name'],
                filePath: $row['file_path'],
                createdAt: new \DateTimeImmutable($row['created_at']),
            ),
            $rows,
        );
    }
}
