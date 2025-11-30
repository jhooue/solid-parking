<?php

declare(strict_types=1);

namespace Jhonatan\CleancodeSolidParking\Domain\Entities;

use Jhonatan\CleancodeSolidParking\Domain\Enum\VehicleType;

final class Vehicle
{
    public function __construct(
        private string $plate,
        private string $type
    ) {
        $this->type = VehicleType::from($type);
    }

    public function plate(): string
    {
        return $this->plate;
    }

    public function type(): string
    {
        return $this->type;
    }
}
