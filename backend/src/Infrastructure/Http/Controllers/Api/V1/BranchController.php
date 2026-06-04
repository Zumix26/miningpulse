<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use App\Bus\CommandBusInterface;
use App\Command\CreateBranchCommand;
use App\Command\DeleteBranchCommand;
use App\Query\GetBranchList;
use Domain\Entity\Branch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Infrastructure\Http\Requests\CreateBranchRequest;

final class BranchController extends Controller
{
    public function __construct(
        private readonly CommandBusInterface $bus,
        private readonly GetBranchList $getBranchList,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $branches = $this->getBranchList->execute(
            customerId: $request->query('customer_id'),
        );

        return response()->json(['data' => $branches]);
    }

    public function store(CreateBranchRequest $request): JsonResponse
    {
        /** @var Branch $branch */
        $branch = $this->bus->dispatch(new CreateBranchCommand(
            customerId: $request->validated('customer_id'),
            name: $request->validated('name'),
        ));

        return response()->json([
            'id' => $branch->id,
            'customer_id' => $branch->customerId,
            'name' => $branch->name,
            'created_at' => $branch->createdAt->format(\DateTimeInterface::ATOM),
        ], 201);
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $this->bus->dispatch(new DeleteBranchCommand(branchId: $id));
        } catch (\DomainException) {
            return response()->json(['error' => 'Branch not found'], 404);
        }

        return response()->json(null, 204);
    }
}
