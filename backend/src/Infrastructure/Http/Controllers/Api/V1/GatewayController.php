<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use App\Bus\CommandBusInterface;
use App\Command\RegisterGatewayCommand;
use App\DTO\GatewayResponseDTO;
use App\Query\GetGatewayList;
use Doctrine\DBAL\Exception;
use Domain\Entity\Gateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Infrastructure\Http\Requests\CreateGatewayRequest;
use Infrastructure\Http\Resources\GatewayResource;

final class GatewayController extends Controller
{
    public function __construct(
        private readonly CommandBusInterface $bus,
        private readonly GetGatewayList $getGatewayList,
    ) {}

    /**
     * @throws \DateMalformedStringException
     * @throws Exception
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => GatewayResource::collection($this->getGatewayList->execute()),
        ]);
    }

    public function create(CreateGatewayRequest $request): GatewayResource
    {
        $command = new RegisterGatewayCommand(
            hardwareId: $request->validated('hardware_id'),
        );

        /** @var Gateway $gateway */
        $gateway = $this->bus->dispatch($command);

        return new GatewayResource(GatewayResponseDTO::fromDomain($gateway, secret: $gateway->secret));
    }
}
