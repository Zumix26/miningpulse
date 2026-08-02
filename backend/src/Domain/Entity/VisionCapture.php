<?php

declare(strict_types=1);

namespace Domain\Entity;

use Domain\Enum\Type\IncidentType;

final class VisionCapture
{
    private function __construct(
        public private(set) string $id,
        public private(set) string $visionNodeId,
        public private(set) string $filePath,
        public private(set) int $fileSize,
        public private(set) \DateTimeImmutable $capturedAt,
        public private(set) ?array $aiResult = null,
    ) {}

    public static function create(
        string $id,
        string $visionNodeId,
        string $filePath,
        int $fileSize,
        \DateTimeImmutable $capturedAt,
    ): self {
        return new self(
            id: $id,
            visionNodeId: $visionNodeId,
            filePath: $filePath,
            fileSize: $fileSize,
            capturedAt: $capturedAt,
        );
    }

    public function recordAnalysis(array $aiResult): void
    {
        $this->aiResult = $aiResult;
    }

    public function detectionType(): ?IncidentType
    {
        return isset($this->aiResult['detection'])
            ? IncidentType::tryFrom((string) $this->aiResult['detection'])
            : null;
    }

    public function confidence(): ?float
    {
        return isset($this->aiResult['confidence'])
            ? (float) $this->aiResult['confidence']
            : null;
    }
}
