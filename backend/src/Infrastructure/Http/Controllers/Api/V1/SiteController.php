<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use App\Bus\CommandBusInterface;
use App\Command\CreateSiteCommand;
use App\Command\DeleteSiteCommand;
use App\Query\GetSiteList;
use Domain\Entity\Site;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Infrastructure\Http\Requests\CreateSiteRequest;

final class SiteController extends Controller
{
    public function __construct(
        private readonly CommandBusInterface $bus,
        private readonly GetSiteList $getSiteList,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $sites = $this->getSiteList->execute(
            customerId: $request->query('customer_id'),
        );

        return response()->json([
            'data' => array_map(static fn ($site) => [
                'id' => $site->id,
                'customer_id' => $site->customerId,
                'name' => $site->name,
                'created_at' => $site->createdAt,
            ], $sites),
        ]);
    }

    public function store(CreateSiteRequest $request): JsonResponse
    {
        /** @var Site $site */
        $site = $this->bus->dispatch(new CreateSiteCommand(
            customerId: $request->validated('customer_id'),
            name: $request->validated('name'),
        ));

        return response()->json([
            'id' => $site->id,
            'customer_id' => $site->customerId,
            'name' => $site->name,
            'created_at' => $site->createdAt->format(\DateTimeInterface::ATOM),
        ], 201);
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $this->bus->dispatch(new DeleteSiteCommand(siteId: $id));
        } catch (\DomainException) {
            return response()->json(['error' => 'Site not found'], 404);
        }

        return response()->json(null, 204);
    }
}
