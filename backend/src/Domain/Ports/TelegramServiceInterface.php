<?php

declare(strict_types=1);

namespace Domain\Ports;

interface TelegramServiceInterface
{
    public function send(string $message): void;
}
