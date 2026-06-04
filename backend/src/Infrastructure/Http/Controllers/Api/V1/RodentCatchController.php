<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use App\Command\RegisterRodentCatchCommand;
use App\Handler\RegisterRodentCatchHandler;
use App\Query\GetRodentCatchesForAllTimeByTrapId;
use Domain\Ports\RodentCatchRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Infrastructure\Http\Requests\RegisterTrapEventRequest;
use Infrastructure\Http\Resources\RodentCatchResource;
use OpenApi\Attributes as OA;

final class RodentCatchController extends Controller
{
    public function __construct(
        private readonly RegisterRodentCatchHandler $handler,
        private readonly RodentCatchRepositoryInterface $repository,
        private readonly GetRodentCatchesForAllTimeByTrapId $getRodentCatchesForAllTimeByTrapId,
    ) {}

    #[OA\Get(
        path: '/v1/rodent-catches',
        operationId: 'listRodentCatches',
        summary: 'Список зафиксированных поимок грызунов',
        tags: ['Rodent Catches'],
        responses: [
            new OA\Response(response: 200, description: 'Список поимок', content: new OA\JsonContent(
                type: 'array',
                items: new OA\Items(ref: '#/components/schemas/RodentCatchResource')
            )),
        ]
    )]
    public function index(string $trapId): JsonResponse
    {
        return response()->json(
            RodentCatchResource::collection($this->repository->findByTrapId($trapId)),
        );
    }

    #[OA\Post(
        path: '/v1/rodent-catches',
        operationId: 'registerRodentCatch',
        summary: 'Зарегистрировать поимку грызуна',
        tags: ['Rodent Catches'],
        responses: [
            new OA\Response(response: 201, description: 'Поимка зарегистрирована'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
        ]
    )]
    public function store(RegisterTrapEventRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $catch = $this->handler->handle(new RegisterRodentCatchCommand(
            trapId: $validated['trap_id'],
            timestamp: $validated['timestamp'],
            batteryLevel: $validated['metadata']['battery_level'],
            rssi: $validated['metadata']['rssi'],
            metadata: $validated['metadata'],
        ));

        return response()->json(new RodentCatchResource($catch), 201);
    }

    public function getRodentCatchCountByTrapId(string $trapId): JsonResponse
    {
        return response()->json($this->getRodentCatchesForAllTimeByTrapId->execute($trapId));
    }
}
