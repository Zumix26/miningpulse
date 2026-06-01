<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use App\Query\GetInsectCountStats;
use App\Query\GetTrapSnapshotsByTrapId;
use Domain\Ports\TrapSnapshotRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Infrastructure\Http\Resources\TrapSnapshotResource;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class TrapSnapshotController extends Controller
{
    public function __construct(
        private readonly GetTrapSnapshotsByTrapId $getSnapshots,
        private readonly GetInsectCountStats $getInsectStats,
        private readonly TrapSnapshotRepositoryInterface $snapshots,
    ) {}

    public function store(Request $request): JsonResponse
    {
        return response()->json(['error' => 'Upload via HTTP not implemented. Use AMQP flow.'], 501);
    }

    public function index(string $trapId): AnonymousResourceCollection
    {
        return TrapSnapshotResource::collection(
            $this->getSnapshots->execute($trapId),
        );
    }

    public function stats(string $trapId): JsonResponse
    {
        return response()->json($this->getInsectStats->execute($trapId));
    }

    public function serve(string $id): StreamedResponse|JsonResponse
    {
        $snapshot = $this->snapshots->findById($id);

        if ($snapshot === null || ! Storage::exists($snapshot->filePath)) {
            return response()->json(['error' => 'Snapshot not found'], 404);
        }

        return Storage::response($snapshot->filePath, null, ['Content-Type' => 'image/jpeg']);
    }
}
