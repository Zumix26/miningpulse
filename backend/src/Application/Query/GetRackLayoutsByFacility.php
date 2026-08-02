<?php

declare(strict_types=1);

namespace App\Query;

use App\DTO\RackLayoutResponseDTO;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityManagerInterface;

final readonly class GetRackLayoutsByFacility
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    /**
     * @return RackLayoutResponseDTO[]
     *
     * @throws Exception|\DateMalformedStringException
     */
    public function execute(string $facilityId): array
    {
        $sql = '
            SELECT
                rl.id,
                rl.facility_id,
                rl.name,
                rl.file_path,
                rl.created_at
            FROM rack_layouts rl
            WHERE rl.facility_id = :facilityId
            ORDER BY rl.created_at ASC
        ';

        $rows = $this->entityManager->getConnection()->fetchAllAssociative($sql, [
            'facilityId' => $facilityId,
        ]);

        return array_map(
            fn (array $row): RackLayoutResponseDTO => new RackLayoutResponseDTO(
                id: $row['id'],
                facilityId: $row['facility_id'],
                name: $row['name'],
                filePath: $row['file_path'],
                createdAt: new \DateTimeImmutable($row['created_at']),
            ),
            $rows,
        );
    }
}
