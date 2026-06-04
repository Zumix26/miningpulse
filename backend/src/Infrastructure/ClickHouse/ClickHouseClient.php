<?php

declare(strict_types=1);

namespace Infrastructure\ClickHouse;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final readonly class ClickHouseClient
{
    private string $baseUrl;

    public function __construct(
        string $host,
        int $port,
        private string $database,
        private string $user,
        private string $password,
    ) {
        $this->baseUrl = "http://{$host}:{$port}/";
    }

    /** @return list<array<string, mixed>> */
    public function query(string $sql): array
    {
        $response = Http::withBasicAuth($this->user, $this->password)
            ->withHeaders(['X-ClickHouse-Database' => $this->database])
            ->withBody($sql.' FORMAT JSONEachRow', 'text/plain')
            ->post($this->baseUrl);

        if ($response->failed()) {
            Log::error('ClickHouse query failed', [
                'sql' => $sql,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [];
        }

        $lines = array_filter(explode("\n", trim($response->body())));

        return array_values(array_map(
            fn (string $line) => json_decode($line, true),
            $lines,
        ));
    }

    /** @param array<string, mixed> $row */
    public function insert(string $table, array $row): void
    {
        $query = "INSERT INTO {$table} FORMAT JSONEachRow";

        $response = Http::withBasicAuth($this->user, $this->password)
            ->withHeaders(['X-ClickHouse-Database' => $this->database])
            ->withBody(json_encode($row), 'application/json')
            ->post($this->baseUrl.'?'.http_build_query(['query' => $query]));

        if ($response->failed()) {
            Log::error('ClickHouse insert failed', [
                'table' => $table,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }
    }
}
