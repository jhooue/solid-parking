<?php

declare(strict_types=1);

namespace Jhonatan\CleancodeSolidParking\Domain\Services;

use DateTimeImmutable;
use Jhonatan\CleancodeSolidParking\Domain\Enum\VehicleType;

final class PricingService
{
    public function calculateAmount(
        string $type,
        DateTimeImmutable $entryAt,
        DateTimeImmutable $exitAt
    ): float {
        $type = VehicleType::from($type);

        $seconds = $exitAt->getTimestamp() - $entryAt->getTimestamp();
        $hours = (int) ceil($seconds / 3600);

        $pricePerHour = match ($type) {
            VehicleType::CAR => 5.0,
            VehicleType::MOTORCYCLE => 3.0,
            VehicleType::TRUCK => 10.0,
            default => 0.0,
        };

        return $hours * $pricePerHour;
    }
}
