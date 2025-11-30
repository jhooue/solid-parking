<?php

declare(strict_types=1);

namespace Jhonatan\CleancodeSolidParking\Domain\Enum;

final class VehicleType
{
    public const CAR = 'car';
    public const MOTORCYCLE = 'motorcycle';
    public const TRUCK = 'truck';

    public static function from(string $value): string
    {
        $value = strtolower(trim($value));

        return match ($value) {
            'car', 'carro' => self::CAR,
            'moto', 'motorcycle' => self::MOTORCYCLE,
            'truck', 'caminhao', 'caminhão' => self::TRUCK,
            default => throw new \InvalidArgumentException('Tipo de veículo inválido'),
        };
    }
}
