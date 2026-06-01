<?php

declare(strict_types=1);

namespace Infrastructure\Bus;

use App\Bus\CommandBusInterface;
use Illuminate\Contracts\Bus\Dispatcher;

final readonly class LaravelCommandBus implements CommandBusInterface
{
    public function __construct(private Dispatcher $dispatcher) {}

    public function dispatch(object $command): mixed
    {
        return $this->dispatcher->dispatch($command);
    }
}
