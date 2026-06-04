<?php

declare(strict_types=1);

namespace Infrastructure\Services;

use Domain\Ports\InsectAnalysisServiceInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

final readonly class InsectAnalysisService implements InsectAnalysisServiceInterface
{
    public function __construct(private string $apiUrl) {}

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function analyze(string $filePath): array
    {
        $response = Http::post($this->apiUrl, ['file_path' => $filePath]);

        $response->throw();

        return $response->json();
    }
}
