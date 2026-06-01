<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controllers\Api\V1;

use App\Bus\CommandBusInterface;
use App\Command\RegisterCustomerCommand;
use App\DTO\CustomerResponseDTO;
use App\Query\GetCustomerList;
use Domain\Entity\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Infrastructure\Http\Requests\CreateCustomerRequest;
use Infrastructure\Http\Resources\CustomerResource;

final class CustomerController extends Controller
{
    public function __construct(
        private readonly CommandBusInterface $bus,
        private readonly GetCustomerList $getCustomerList,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => array_map(
                fn (CustomerResponseDTO $dto) => (new CustomerResource($dto))->toArray(request()),
                $this->getCustomerList->execute(),
            ),
        ]);
    }

    public function store(CreateCustomerRequest $request): JsonResponse
    {
        $command = new RegisterCustomerCommand(
            name: $request->validated('name'),
            email: $request->validated('email'),
            status: $request->validated('status') ?? 'active',
        );

        /** @var Customer $customer */
        $customer = $this->bus->dispatch($command);

        return new CustomerResource(CustomerResponseDTO::fromDomain($customer))
            ->response()
            ->setStatusCode(201);
    }
}
