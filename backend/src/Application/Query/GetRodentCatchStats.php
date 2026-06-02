<?php

declare(strict_types=1);

namespace App\Query;

use Doctrine\ORM\EntityManagerInterface;

final readonly class GetRodentCatchStats
{
    public function __construct(private EntityManagerInterface $entityManager) {}

    /**
     * @return array<array{date: string, total: int}>
     */
    public function execute(string $trapId): array
    {
        $sql = <<<'SQL'
            SELECT
                TO_CHAR(caught_at, 'YYYY-MM-DD') AS date,
                COUNT(*) AS total
            FROM trap_events
            WHERE trap_id = :trapId
            GROUP BY TO_CHAR(caught_at, 'YYYY-MM-DD')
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
