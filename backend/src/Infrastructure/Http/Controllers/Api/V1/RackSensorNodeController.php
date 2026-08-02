<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use App\Bus\CommandBusInterface;
use App\Command\RegisterRackSensorNodeCommand;
use App\DTO\RackSensorNodeResponseDTO;
use App\Query\GetRackSensorNodeList;
use Domain\Entity\RackSensorNode;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Infrastructure\Http\Requests\CreateRackSensorNodeRequest;
use Infrastructure\Http\Resources\RackSensorNodeResource;

final class RackSensorNodeController extends Controller
{
    public function __construct(
        private readonly CommandBusInterface $bus,
        private readonly GetRackSensorNodeList $getRackSensorNodeList,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => RackSensorNodeResource::collection($this->getRackSensorNodeList->execute()),
        ]);
    }

    public function create(CreateRackSensorNodeRequest $request): JsonResponse
    {
        $command = new RegisterRackSensorNodeCommand(
            hardwareId: $request->validated('hardware_id'),
        );

        /** @var RackSensorNode $sensorNode */
        $sensorNode = $this->bus->dispatch($command);

        return new RackSensorNodeResource(RackSensorNodeResponseDTO::fromDomain($sensorNode))
            ->response()
            ->setStatusCode(201);
    }
}
