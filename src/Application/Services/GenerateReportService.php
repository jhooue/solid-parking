<?php

declare(strict_types=1);

namespace Jhonatan\CleancodeSolidParking\Application\Services;

use Jhonatan\CleancodeSolidParking\Domain\Repositories\ParkingSessionRepositoryInterface;

final class GenerateReportService
{
    public function __construct(
        private ParkingSessionRepositoryInterface $repository
    ) {
    }

    public function execute(): array
    {
        $sessions = $this->repository->findClosed();

        $result = [];

        foreach ($sessions as $session) {
            // agora type() já retorna string normal
            $type = $session->type();

            if (!isset($result[$type])) {
                $result[$type] = [
                    'count' => 0,
                    'amount' => 0.0,
                ];
            }

            $result[$type]['count']++;
            $result[$type]['amount'] += $session->amount() ?? 0.0;
        }

        return $result;
    }
}
