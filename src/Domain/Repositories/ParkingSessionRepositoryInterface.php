<?php

declare(strict_types=1);

namespace Jhonatan\CleancodeSolidParking\Domain\Repositories;

use Jhonatan\CleancodeSolidParking\Domain\Entities\ParkingSession;

interface ParkingSessionRepositoryInterface
{
    public function add(ParkingSession $session): ParkingSession;

    public function findOpenByPlate(string $plate): ?ParkingSession;

    public function update(ParkingSession $session): void;

    /**
     * @return ParkingSession[]
     */
    public function findClosed(): array;
}
