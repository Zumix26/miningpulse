<?php

declare(strict_types=1);

namespace Domain\Entity;

final class TrapSnapshot
{
    private function __construct(
        public private(set) string $id,
        public private(set) string $trapId,
        public private(set) string $filePath,
        public private(set) int $fileSize,
        public private(set) \DateTimeImmutable $capturedAt,
        public private(set) ?array $aiResult = null,
    ) {}

    public static function create(
        string $id,
        string $trapId,
        string $filePath,
        int $fileSize,
        \DateTimeImmutable $capturedAt,
    ): self {
        return new self(
            id: $id,
            trapId: $trapId,
            filePath: $filePath,
            fileSize: $fileSize,
            capturedAt: $capturedAt,
        );
    }

    public function recordAnalysis(array $aiResult): void
    {
        $this->aiResult = $aiResult;
    }

    public function insectCount(): ?int
    {
        return isset($this->aiResult['insect_count'])
            ? (int) $this->aiResult['insect_count']
            : null;
    }
}
