<?php

declare(strict_types=1);

namespace App\Query;

use Doctrine\ORM\EntityManagerInterface;

final readonly class GetInsectCountStats
{
    public function __construct(private EntityManagerInterface $entityManager) {}

    /**
     * @return array<array{date: string, total: int}>
     */
    public function execute(string $trapId): array
    {
        $sql = <<<'SQL'
            SELECT
                TO_CHAR(captured_at, 'YYYY-MM-DD') AS date,
                COALESCE(SUM((ai_result->>'insect_count')::int), 0) AS total
            FROM trap_photos
            WHERE trap_id = :trapId
              AND ai_result IS NOT NULL
              AND ai_result ? 'insect_count'
            GROUP BY TO_CHAR(captured_at, 'YYYY-MM-DD')
            ORDER BY date ASC
        SQL;

        $rows = $this->entityManager
            ->getConnection()
            ->executeQuery($sql, ['trapId' => $trapId])
            ->fetchAllAssociative();

        return array_map(
            fn (array $row) => ['date' => $row['date'], 'total' => (int) $row['total']],
            $rows,
        );
    }
}
