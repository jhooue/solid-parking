<?php

declare(strict_types=1);

namespace Jhonatan\CleancodeSolidParking\Application\Services;

use DateTimeImmutable;
use RuntimeException;
use Jhonatan\CleancodeSolidParking\Domain\Repositories\ParkingSessionRepositoryInterface;
use Jhonatan\CleancodeSolidParking\Domain\Services\PricingService;

final class RegisterExitService
{
    public function __construct(
        private ParkingSessionRepositoryInterface $repository,
        private PricingService $pricingService
    ) {
    }

    public function execute(string $plate): void
    {
        $session = $this->repository->findOpenByPlate($plate);

        if ($session === null) {
            throw new RuntimeException('Nenhuma sessão aberta para esta placa.');
        }

        $exitAt = new DateTimeImmutable();
        $amount = $this->pricingService->calculateAmount(
            $session->type(),
            $session->entryAt(),
            $exitAt
        );

        $closed = $session->close($exitAt, $amount);

        $this->repository->update($closed);
    }
}
