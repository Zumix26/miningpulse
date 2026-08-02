<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use App\Command\RegisterIncidentEventCommand;
use App\Handler\RegisterIncidentEventHandler;
use App\Query\GetIncidentEventsForAllTimeBySensorId;
use Domain\Enum\Type\IncidentType;
use Domain\Ports\IncidentEventRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Infrastructure\Http\Requests\RegisterIncidentEventRequest;
use Infrastructure\Http\Resources\IncidentEventResource;
use OpenApi\Attributes as OA;

final class IncidentEventController extends Controller
{
    public function __construct(
        private readonly RegisterIncidentEventHandler $handler,
        private readonly IncidentEventRepositoryInterface $repository,
        private readonly GetIncidentEventsForAllTimeBySensorId $getIncidentEventsForAllTimeBySensorId,
    ) {}

    #[OA\Get(
        path: '/v1/incident-events',
        operationId: 'listIncidentEvents',
        summary: 'Список зафиксированных инцидентов',
        tags: ['Incident Events'],
        responses: [
            new OA\Response(response: 200, description: 'Список инцидентов', content: new OA\JsonContent(
                type: 'array',
                items: new OA\Items(ref: '#/components/schemas/IncidentEventResource')
            )),
        ]
    )]
    public function index(string $sensorId): JsonResponse
    {
        return response()->json(
            IncidentEventResource::collection($this->repository->findBySensorNodeId($sensorId)),
        );
    }

    #[OA\Post(
        path: '/v1/incident-events',
        operationId: 'registerIncidentEvent',
        summary: 'Зарегистрировать инцидент',
        tags: ['Incident Events'],
        responses: [
            new OA\Response(response: 201, description: 'Инцидент зарегистрирован'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
        ]
    )]
    public function store(RegisterIncidentEventRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $incident = $this->handler->handle(new RegisterIncidentEventCommand(
            sensorNodeId: $validated['sensor_node_id'],
            type: IncidentType::from($validated['type']),
            timestamp: $validated['timestamp'],
            batteryLevel: $validated['metadata']['battery_level'],
            rssi: $validated['metadata']['rssi'],
            metadata: $validated['metadata'],
        ));

        return response()->json(new IncidentEventResource($incident), 201);
    }

    public function getIncidentCountBySensorId(string $sensorId): JsonResponse
    {
        return response()->json($this->getIncidentEventsForAllTimeBySensorId->execute($sensorId));
    }
}
