<?php

declare(strict_types=1);

namespace App\Handler;

use Domain\Entity\VisionCapture;
use Domain\Entity\VisionNode;
use Domain\Events\VisionCaptureReceived;
use Domain\Ports\DeviceRepositoryInterface;
use Domain\Ports\VisionCaptureRepositoryInterface;
use Domain\ValueObject\HardwareId;

final readonly class RecordVisionCaptureHandler
{
    public function __construct(
        private DeviceRepositoryInterface $deviceRepository,
        private VisionCaptureRepositoryInterface $captureRepository,
    ) {}

    public function handle(
        string $hardwareId,
        string $filePath,
        int $fileSize,
        \DateTimeImmutable $capturedAt,
    ): void {
        $device = $this->deviceRepository->findByHardwareId(new HardwareId($hardwareId));

        if (! $device instanceof VisionNode) {
            throw new \DomainException("VisionNode with hardware ID '{$hardwareId}' not found.");
        }

        $capture = VisionCapture::create(
            id: $this->captureRepository->nextIdentity(),
            visionNodeId: $device->id,
            filePath: $filePath,
            fileSize: $fileSize,
            capturedAt: $capturedAt,
        );

        $this->captureRepository->save($capture);

        $device->recordCapture($capturedAt);
        $this->deviceRepository->save($device);

        event(new VisionCaptureReceived(
            captureId: $capture->id,
            visionNodeId: $device->id,
            visionNodeHardwareId: $hardwareId,
            filePath: $filePath,
            capturedAt: $capturedAt,
        ));
    }
}
