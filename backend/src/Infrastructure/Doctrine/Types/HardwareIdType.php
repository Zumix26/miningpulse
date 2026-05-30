<?php

declare(strict_types=1);

namespace Infrastructure\Doctrine\Types;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;
use Domain\ValueObject\HardwareId;

final class HardwareIdType extends Type
{
    public const string NAME = 'hardware_id';

    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return $platform->getStringTypeDeclarationSQL($column);
    }

    public function convertToPHPValue($value, AbstractPlatform $platform): ?HardwareId
    {
        return $value === null ? null : new HardwareId((string) $value);
    }

    public function convertToDatabaseValue($value, AbstractPlatform $platform): ?string
    {
        return $value instanceof HardwareId ? $value->value : null;
    }

    public function getName(): string
    {
        return self::NAME;
    }
}
