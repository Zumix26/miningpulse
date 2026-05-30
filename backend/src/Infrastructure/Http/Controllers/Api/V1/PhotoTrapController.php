<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use App\Bus\CommandBusInterface;
use App\Command\RegisterPhotoTrapCommand;
use App\DTO\PhotoTrapResponseDTO;
use App\Query\GetPhotoTrapList;
use Doctrine\DBAL\Exception;
use Domain\Entity\PhotoTrap;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Infrastructure\Http\Requests\CreatePhotoTrapRequest;
use Infrastructure\Http\Resources\PhotoTrapResource;

final class PhotoTrapController extends Controller
{
    public function __construct(
        private readonly CommandBusInterface $bus,
        private readonly GetPhotoTrapList $getPhotoTrapList,
    ) {}

    /**
     * @throws Exception
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => array_map(
                fn (PhotoTrapResponseDTO $dto) => new PhotoTrapResource($dto)->toArray(request()),
                $this->getPhotoTrapList->execute(),
            ),
        ]);
    }

    public function create(CreatePhotoTrapRequest $request): JsonResponse
    {
        $command = new RegisterPhotoTrapCommand(
            hardwareId: $request->validated('hardware_id'),
            connectionType: $request->validated('connection_type'),
            gatewayId: $request->validated('gateway_id'),
        );

        /** @var PhotoTrap $photoTrap */
        $photoTrap = $this->bus->dispatch($command);

        return new PhotoTrapResource(PhotoTrapResponseDTO::fromDomain($photoTrap))
            ->response()
            ->setStatusCode(201);
    }
}
