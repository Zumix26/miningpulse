<?php

declare(strict_types=1);

namespace Infrastructure\Bus;

use Psr\Log\LoggerInterface;

final readonly class LogCommandPipe
{
    public function __construct(private LoggerInterface $logger) {}

    public function handle(object $command, \Closure $next): mixed
    {
        $name = class_basename($command);
        $start = hrtime(true);

        try {
            $result = $next($command);

            $ms = intdiv(hrtime(true) - $start, 1_000_000);
            $this->logger->info("Command {$name} handled in {$ms}ms");

            return $result;
        } catch (\Throwable $e) {
            $this->logger->error("Command {$name} failed: {$e->getMessage()}");
            throw $e;
        }
    }
}
