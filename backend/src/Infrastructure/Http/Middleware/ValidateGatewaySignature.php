<?php

declare(strict_types=1);

namespace Infrastructure\Http\Middleware;

use Closure;
use Domain\Entity\Gateway;
use Domain\Ports\DeviceRepositoryInterface;
use Domain\ValueObject\HardwareId;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class ValidateGatewaySignature
{
    public function __construct(
        private readonly DeviceRepositoryInterface $deviceRepository,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $hardwareId = $request->header('X-Gateway-Key');

        if (empty($hardwareId)) {
            return response()->json(['error' => 'Missing X-Gateway-Key header'], 401);
        }

        try {
            $gateway = $this->deviceRepository->findByHardwareId(new HardwareId($hardwareId));
        } catch (\InvalidArgumentException) {
            return response()->json(['error' => 'Invalid API key'], 401);
        }

        if (! $gateway instanceof Gateway) {
            return response()->json(['error' => 'Invalid API key'], 401);
        }

        $signature = $request->header('X-Gateway-Signature');

        if (empty($signature)) {
            return response()->json(['error' => 'Missing X-Gateway-Signature header'], 401);
        }

        $payload = $request->getContent();
        $secret = $gateway->secret;

        if (! hash_equals(hash_hmac('sha256', $payload, $secret), $signature)) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $gateway->updateLastSeen(new \DateTimeImmutable());
        $this->deviceRepository->save($gateway);

        $request->attributes->set('gateway', $gateway);

        return $next($request);
    }
}
