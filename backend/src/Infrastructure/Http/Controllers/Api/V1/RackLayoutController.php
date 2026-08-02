<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use App\Bus\CommandBusInterface;
use App\Command\UploadRackLayoutCommand;
use App\DTO\RackLayoutResponseDTO;
use App\Query\GetDevicesByRackLayout;
use App\Query\GetRackLayoutsByFacility;
use Doctrine\DBAL\Exception;
use Domain\Entity\RackLayout;
use Domain\Ports\RackLayoutRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Infrastructure\Http\Requests\UploadRackLayoutRequest;
use Infrastructure\Http\Resources\RackLayoutResource;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class RackLayoutController extends Controller
{
    public function __construct(
        private readonly CommandBusInterface $bus,
        private readonly GetRackLayoutsByFacility $getRackLayoutsByFacility,
        private readonly GetDevicesByRackLayout $getDevicesByRackLayout,
        private readonly RackLayoutRepositoryInterface $rackLayouts,
    ) {}

    /**
     * @throws Exception
     * @throws \DateMalformedStringException
     */
    public function index(string $facilityId): JsonResponse
    {
        $layouts = $this->getRackLayoutsByFacility->execute($facilityId);

        return response()->json([
            'data' => RackLayoutResource::collection($layouts),
        ]);
    }

    public function store(UploadRackLayoutRequest $request, string $facilityId): JsonResponse
    {
        $path = $request->file('image')->store('rack-layouts', 'local');

        $command = new UploadRackLayoutCommand(
            facilityId: $facilityId,
            name: $request->validated('name'),
            filePath: $path,
        );

        /** @var RackLayout $rackLayout */
        $rackLayout = $this->bus->dispatch($command);

        return new RackLayoutResource(new RackLayoutResponseDTO(
            id: $rackLayout->id,
            facilityId: $rackLayout->facilityId,
            name: $rackLayout->name,
            filePath: $rackLayout->filePath,
            createdAt: $rackLayout->createdAt,
        ))->response()->setStatusCode(201);
    }

    public function destroy(string $id): JsonResponse
    {
        $rackLayout = $this->rackLayouts->findById($id);

        if ($rackLayout === null) {
            return response()->json(['error' => 'Rack layout not found'], 404);
        }

        Storage::disk('local')->delete($rackLayout->filePath);
        $this->rackLayouts->delete($rackLayout);

        return response()->json(null, 204);
    }

    public function showImage(string $id): StreamedResponse|JsonResponse
    {
        $rackLayout = $this->rackLayouts->findById($id);

        if ($rackLayout === null || ! Storage::disk('local')->exists($rackLayout->filePath)) {
            return response()->json(['error' => 'Rack layout not found'], 404);
        }

        $mime = str_ends_with($rackLayout->filePath, '.pdf') ? 'application/pdf' : 'image/jpeg';

        return Storage::disk('local')->response($rackLayout->filePath, null, ['Content-Type' => $mime]);
    }

    /**
     * @throws Exception
     */
    public function listDevices(string $id): JsonResponse
    {
        return response()->json([
            'data' => $this->getDevicesByRackLayout->execute($id),
        ]);
    }
}
