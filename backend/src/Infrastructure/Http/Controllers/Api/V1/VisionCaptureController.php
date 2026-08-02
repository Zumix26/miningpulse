<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use App\Query\GetVisionCapturesBySensorId;
use App\Query\GetVisionDetectionsForAllTimeBySensorId;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Controller;
use Infrastructure\Http\Resources\VisionCaptureResource;

final class VisionCaptureController extends Controller
{
    public function __construct(
        private readonly GetVisionCapturesBySensorId $getVisionCapturesBySensorId,
        private readonly GetVisionDetectionsForAllTimeBySensorId $getVisionDetectionsForAllTimeBySensorId,
    ) {}

    public function store(Request $request): JsonResponse
    {
        return response()->json(['error' => 'Upload via HTTP not implemented. Use AMQP flow.'], 501);
    }

    public function index(string $visionNodeId): AnonymousResourceCollection
    {
        return VisionCaptureResource::collection(
            $this->getVisionCapturesBySensorId->execute($visionNodeId),
        );
    }

    public function getDetectionCountByVisionNodeId(string $visionNodeId): JsonResponse
    {
        return response()->json($this->getVisionDetectionsForAllTimeBySensorId->execute($visionNodeId));
    }
}
