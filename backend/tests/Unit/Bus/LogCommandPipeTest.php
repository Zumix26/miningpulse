<?php

declare(strict_types=1);

use Infrastructure\Bus\LogCommandPipe;
use Psr\Log\LoggerInterface;

test('logs info after successful command execution', function () {
    $logger = Mockery::mock(LoggerInterface::class);
    $command = new stdClass();
    $executed = false;

    $next = function ($cmd) use (&$executed) {
        $executed = true;

        return 'result';
    };

    $logger->shouldReceive('info')
        ->once()
        ->withArgs(fn (string $msg) => str_contains($msg, 'stdClass') && str_contains($msg, 'ms'));

    $pipe = new LogCommandPipe($logger);
    $result = $pipe->handle($command, $next);

    expect($executed)->toBeTrue()
        ->and($result)->toBe('result');
});

test('info is called only after next() completes', function () {
    $logger = Mockery::mock(LoggerInterface::class);
    $order = [];

    $next = function ($cmd) use (&$order) {
        $order[] = 'handler';

        return null;
    };

    $logger->shouldReceive('info')
        ->once()
        ->withArgs(function () use (&$order) {
            $order[] = 'log';

            return true;
        });

    new LogCommandPipe($logger)->handle(new stdClass(), $next);

    expect($order)->toBe(['handler', 'log']);
});

test('logs error and rethrows on exception', function () {
    $logger = Mockery::mock(LoggerInterface::class);

    $next = fn ($cmd) => throw new RuntimeException('something broke');

    $logger->shouldNotReceive('info');
    $logger->shouldReceive('error')
        ->once()
        ->withArgs(fn (string $msg) => str_contains($msg, 'something broke'));

    expect(fn () => (new LogCommandPipe($logger))->handle(new stdClass(), $next))
        ->toThrow(RuntimeException::class, 'something broke');
});
