<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use App\Query\GetInsectCountsForAllTimeByTrapId;
use App\Query\GetTrapSnapshotsByTrapId;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Controller;
use Infrastructure\Http\Resources\TrapSnapshotResource;

final class TrapSnapshotController extends Controller
{
    public function __construct(
        private readonly GetTrapSnapshotsByTrapId $getTrapSnapshotsByTrapId,
        private readonly GetInsectCountsForAllTimeByTrapId $getInsectCountsForAllTimeByTrapId,
    ) {}

    public function store(Request $request): JsonResponse
    {
        return response()->json(['error' => 'Upload via HTTP not implemented. Use AMQP flow.'], 501);
    }

    public function index(string $trapId): AnonymousResourceCollection
    {
        return TrapSnapshotResource::collection(
            $this->getTrapSnapshotsByTrapId->execute($trapId),
        );
    }

    public function getInsectCountByTrapId(string $trapId): JsonResponse
    {
        return response()->json($this->getInsectCountsForAllTimeByTrapId->execute($trapId));
    }
}
