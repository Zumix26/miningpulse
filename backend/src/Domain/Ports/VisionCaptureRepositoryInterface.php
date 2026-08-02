<?php

declare(strict_types=1);

namespace Domain\Ports;

use Domain\Entity\VisionCapture;

interface VisionCaptureRepositoryInterface
{
    public function save(VisionCapture $capture): void;

    public function findById(string $id): ?VisionCapture;

    public function nextIdentity(): string;
}
