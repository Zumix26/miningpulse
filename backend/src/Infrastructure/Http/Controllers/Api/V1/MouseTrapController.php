<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use App\Bus\CommandBusInterface;
use App\Command\RegisterMouseTrapCommand;
use App\DTO\MouseTrapResponseDTO;
use App\Query\GetMouseTrapList;
use Domain\Entity\MouseTrap;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Infrastructure\Http\Requests\CreateTrapRequest;
use Infrastructure\Http\Resources\MouseTrapResource;

final class MouseTrapController extends Controller
{
    public function __construct(
        private readonly CommandBusInterface $bus,
        private readonly GetMouseTrapList $getMouseTrapList,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => array_map(
                fn (MouseTrapResponseDTO $dto) => (new MouseTrapResource($dto))->toArray(request()),
                $this->getMouseTrapList->execute(),
            ),
        ]);
    }

    public function create(CreateTrapRequest $request): JsonResponse
    {
        $command = new RegisterMouseTrapCommand(
            hardwareId: $request->validated('hardware_id'),
            connectionType: $request->validated('connection_type'),
            gatewayId: $request->validated('gateway_id'),
        );

        /** @var MouseTrap $mouseTrap */
        $mouseTrap = $this->bus->dispatch($command);

        return new MouseTrapResource(MouseTrapResponseDTO::fromDomain($mouseTrap))
            ->response()
            ->setStatusCode(201);
    }
}
