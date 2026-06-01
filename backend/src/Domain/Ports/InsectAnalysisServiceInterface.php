<?php

declare(strict_types=1);

namespace Domain\Ports;

interface InsectAnalysisServiceInterface
{
    /**
     * @return array<string, mixed>
     */
    public function analyze(string $filePath): array;
}
