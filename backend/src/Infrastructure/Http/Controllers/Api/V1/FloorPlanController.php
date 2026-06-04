<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use App\Bus\CommandBusInterface;
use App\Command\UploadFloorPlanCommand;
use App\DTO\FloorPlanResponseDTO;
use App\Query\GetDevicesByFloorPlan;
use App\Query\GetFloorPlansByBuilding;
use Doctrine\DBAL\Exception;
use Domain\Entity\FloorPlan;
use Domain\Ports\FloorPlanRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Infrastructure\Http\Requests\UploadFloorPlanRequest;
use Infrastructure\Http\Resources\FloorPlanResource;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class FloorPlanController extends Controller
{
    public function __construct(
        private readonly CommandBusInterface $bus,
        private readonly GetFloorPlansByBuilding $getFloorPlansByBuilding,
        private readonly GetDevicesByFloorPlan $getDevicesByFloorPlan,
        private readonly FloorPlanRepositoryInterface $floorPlans,
    ) {}

    /**
     * @throws Exception
     * @throws \DateMalformedStringException
     */
    public function index(string $buildingId): JsonResponse
    {
        $plans = $this->getFloorPlansByBuilding->execute($buildingId);

        return response()->json([
            'data' => FloorPlanResource::collection($plans),
        ]);
    }

    public function store(UploadFloorPlanRequest $request, string $buildingId): JsonResponse
    {
        $path = $request->file('image')->store('floor-plans', 'local');

        $command = new UploadFloorPlanCommand(
            buildingId: $buildingId,
            name: $request->validated('name'),
            filePath: $path,
        );

        /** @var FloorPlan $floorPlan */
        $floorPlan = $this->bus->dispatch($command);

        return new FloorPlanResource(new FloorPlanResponseDTO(
            id: $floorPlan->id,
            buildingId: $floorPlan->buildingId,
            name: $floorPlan->name,
            filePath: $floorPlan->filePath,
            createdAt: $floorPlan->createdAt,
        ))->response()->setStatusCode(201);
    }

    public function destroy(string $id): JsonResponse
    {
        $floorPlan = $this->floorPlans->findById($id);

        if ($floorPlan === null) {
            return response()->json(['error' => 'Floor plan not found'], 404);
        }

        Storage::disk('local')->delete($floorPlan->filePath);
        $this->floorPlans->delete($floorPlan);

        return response()->json(null, 204);
    }

    public function showImage(string $id): StreamedResponse|JsonResponse
    {
        $floorPlan = $this->floorPlans->findById($id);

        if ($floorPlan === null || ! Storage::disk('local')->exists($floorPlan->filePath)) {
            return response()->json(['error' => 'Floor plan not found'], 404);
        }

        $mime = str_ends_with($floorPlan->filePath, '.pdf') ? 'application/pdf' : 'image/jpeg';

        return Storage::disk('local')->response($floorPlan->filePath, null, ['Content-Type' => $mime]);
    }

    /**
     * @throws Exception
     */
    public function listDevices(string $id): JsonResponse
    {
        return response()->json([
            'data' => $this->getDevicesByFloorPlan->execute($id),
        ]);
    }
}
