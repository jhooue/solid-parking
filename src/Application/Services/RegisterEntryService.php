<?php

declare(strict_types=1);

namespace Jhonatan\CleancodeSolidParking\Application\Services;

use DateTimeImmutable;
use Jhonatan\CleancodeSolidParking\Domain\Entities\ParkingSession;
use Jhonatan\CleancodeSolidParking\Domain\Enum\VehicleType;
use Jhonatan\CleancodeSolidParking\Domain\Repositories\ParkingSessionRepositoryInterface;

final class RegisterEntryService
{
    public function __construct(
        private ParkingSessionRepositoryInterface $repository
    ) {
    }

    public function execute(string $plate, string $type): ParkingSession
    {
        $normalizedType = VehicleType::from($type);

        $session = new ParkingSession(
            id: null,
            plate: $plate,
            type: $normalizedType,
            entryAt: new DateTimeImmutable()
        );

        return $this->repository->add($session);
    }
}
