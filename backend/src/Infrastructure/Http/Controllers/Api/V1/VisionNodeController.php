<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use App\Bus\CommandBusInterface;
use App\Command\RegisterVisionNodeCommand;
use App\DTO\VisionNodeResponseDTO;
use App\Query\GetVisionNodeList;
use Doctrine\DBAL\Exception;
use Domain\Entity\VisionNode;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Infrastructure\Http\Requests\CreateVisionNodeRequest;
use Infrastructure\Http\Resources\VisionNodeResource;

final class VisionNodeController extends Controller
{
    public function __construct(
        private readonly CommandBusInterface $bus,
        private readonly GetVisionNodeList $getVisionNodeList,
    ) {}

    /**
     * @throws Exception
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => VisionNodeResource::collection($this->getVisionNodeList->execute()),
        ]);
    }

    public function create(CreateVisionNodeRequest $request): JsonResponse
    {
        $command = new RegisterVisionNodeCommand(
            hardwareId: $request->validated('hardware_id'),
        );

        /** @var VisionNode $visionNode */
        $visionNode = $this->bus->dispatch($command);

        return new VisionNodeResource(VisionNodeResponseDTO::fromDomain($visionNode))
            ->response()
            ->setStatusCode(201);
    }
}
