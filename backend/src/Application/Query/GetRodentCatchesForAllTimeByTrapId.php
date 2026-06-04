<?php

declare(strict_types=1);

namespace App\Query;

use Illuminate\Support\Facades\Cache;
use Infrastructure\ClickHouse\ClickHouseClient;

final readonly class GetRodentCatchesForAllTimeByTrapId
{
    public const string CACHE_KEY_PREFIX = 'rodent_stats_';

    private const int CACHE_TTL = 900;

    public function __construct(private ClickHouseClient $client) {}

    /** @return list<array{date: string, total: int}> */
    public function execute(string $trapId): array
    {
        return Cache::remember(
            self::CACHE_KEY_PREFIX.$trapId,
            self::CACHE_TTL,
            function () use ($trapId): array {
                $rows = $this->client->query(
                    "SELECT
                        formatDateTime(caught_at, '%Y-%m-%d') AS date,
                        count() AS total
                    FROM rodent_catches
                    WHERE trap_id = '{$trapId}'
                    GROUP BY date
                    ORDER BY date ASC"
                );

                return array_map(
                    fn (array $row) => ['date' => $row['date'], 'total' => (int) $row['total']],
                    $rows,
                );
            },
        );
    }
}
