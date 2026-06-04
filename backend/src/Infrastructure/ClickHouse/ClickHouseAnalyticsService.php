<?php

declare(strict_types=1);

namespace Infrastructure\ClickHouse;

use Domain\Entity\RodentCatch;
use Domain\Entity\TrapSnapshot;
use Domain\Ports\AnalyticsWriterInterface;

final readonly class ClickHouseAnalyticsService implements AnalyticsWriterInterface
{
    public function __construct(private ClickHouseClient $client) {}

    public function writeRodentCatch(RodentCatch $catch): void
    {
        $this->client->insert('rodent_catches', [
            'id' => $catch->id,
            'trap_id' => $catch->trapId,
            'caught_at' => $catch->caughtAt->format('Y-m-d H:i:s'),
            'battery_level' => $catch->batteryLevel,
            'rssi' => $catch->rssi,
        ]);
    }

    public function writeTrapSnapshot(TrapSnapshot $snapshot): void
    {
        $this->client->insert('trap_snapshots', [
            'id' => $snapshot->id,
            'trap_id' => $snapshot->trapId,
            'file_path' => $snapshot->filePath,
            'file_size' => $snapshot->fileSize,
            'captured_at' => $snapshot->capturedAt->format('Y-m-d H:i:s'),
            'insect_count' => $snapshot->insectCount() ?? 0,
            'insect_type' => $snapshot->aiResult['insect_type'] ?? '',
        ]);
    }
}
