<?php

declare(strict_types=1);

namespace Jhonatan\CleancodeSolidParking\Domain\Entities;

use DateTimeImmutable;
use Jhonatan\CleancodeSolidParking\Domain\Enum\VehicleType;

final class ParkingSession
{
    public function __construct(
        private ?int $id,
        private string $plate,
        private string $type,
        private DateTimeImmutable $entryAt,
        private ?DateTimeImmutable $exitAt = null,
        private ?float $amount = null
    ) {
        $this->type = VehicleType::from($type);
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function plate(): string
    {
        return $this->plate;
    }

    public function type(): string
    {
        return $this->type;
    }

    public function entryAt(): DateTimeImmutable
    {
        return $this->entryAt;
    }

    public function exitAt(): ?DateTimeImmutable
    {
        return $this->exitAt;
    }

    public function amount(): ?float
    {
        return $this->amount;
    }

    public function close(DateTimeImmutable $exitAt, float $amount): self
    {
        return new self(
            $this->id,
            $this->plate,
            $this->type,
            $this->entryAt,
            $exitAt,
            $amount
        );
    }
}
