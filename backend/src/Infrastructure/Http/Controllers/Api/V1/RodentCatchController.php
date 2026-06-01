<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Infrastructure\Http\Requests\RegisterTrapEventRequest;
use OpenApi\Attributes as OA;

final class RodentCatchController extends Controller
{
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
    public function index(): JsonResponse
    {
        return response()->json(['error' => 'Not implemented.'], 501);
    }

    #[OA\Post(
        path: '/v1/rodent-catches',
        operationId: 'registerRodentCatch',
        description: 'Зарегистрировать факт поимки грызуна. Требует HMAC подпись в заголовке X-Signature.',
        summary: 'Зарегистрировать поимку грызуна',
        security: [['HmacSignature' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/RegisterTrapEventRequest')
        ),
        tags: ['Rodent Catches'],
        responses: [
            new OA\Response(response: 201, description: 'Поимка зарегистрирована', content: new OA\JsonContent(ref: '#/components/schemas/RodentCatchResource')),
            new OA\Response(response: 401, description: 'Неверная подпись'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
        ]
    )]
    public function store(RegisterTrapEventRequest $request): JsonResponse
    {
        return response()->json(['error' => 'Not implemented.'], 501);
    }
}
