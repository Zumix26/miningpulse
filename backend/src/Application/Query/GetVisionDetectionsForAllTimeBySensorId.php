<?php

declare(strict_types=1);

namespace App\Query;

use Illuminate\Support\Facades\Cache;
use Infrastructure\ClickHouse\ClickHouseClient;

final readonly class GetVisionDetectionsForAllTimeBySensorId
{
    public const string CACHE_KEY_PREFIX = 'vision_detection_stats_';

    private const int CACHE_TTL = 900;

    public function __construct(private ClickHouseClient $client) {}

    /** @return list<array{date: string, total: int}> */
    public function execute(string $sensorId): array
    {
        return Cache::remember(
            self::CACHE_KEY_PREFIX.$sensorId,
            self::CACHE_TTL,
            function () use ($sensorId): array {
                $rows = $this->client->query(
                    "SELECT
                        formatDateTime(captured_at, '%Y-%m-%d') AS date,
                        countIf(detection_type != '' AND detection_type != 'none') AS total
                    FROM vision_captures
                    WHERE vision_node_id = '{$sensorId}'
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
