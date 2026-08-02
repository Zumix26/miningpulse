<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use App\Bus\CommandBusInterface;
use App\Command\PlaceDeviceCommand;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Infrastructure\Http\Requests\PlaceDeviceRequest;

final class DeviceController extends Controller
{
    public function __construct(
        private readonly CommandBusInterface $bus,
    ) {}

    public function placeInRackLayout(PlaceDeviceRequest $request, string $deviceId): JsonResponse
    {
        $this->bus->dispatch(new PlaceDeviceCommand(
            deviceId: $deviceId,
            rackLayoutId: $request->validated('rack_layout_id'),
            xCoord: $request->validated('x_coord') !== null ? (float) $request->validated('x_coord') : null,
            yCoord: $request->validated('y_coord') !== null ? (float) $request->validated('y_coord') : null,
        ));

        return response()->json(null, 204);
    }
}
