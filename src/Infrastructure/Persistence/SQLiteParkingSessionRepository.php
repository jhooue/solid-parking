<?php

declare(strict_types=1);

namespace Jhonatan\CleancodeSolidParking\Infrastructure\Persistence;

use DateTimeImmutable;
use PDO;
use Jhonatan\CleancodeSolidParking\Domain\Entities\ParkingSession;
use Jhonatan\CleancodeSolidParking\Domain\Enum\VehicleType;
use Jhonatan\CleancodeSolidParking\Domain\Repositories\ParkingSessionRepositoryInterface;

final class SQLiteParkingSessionRepository implements ParkingSessionRepositoryInterface
{
    public function __construct(
        private PDO $connection
    ) {
    }

    public function add(ParkingSession $session): ParkingSession
    {
        $stmt = $this->connection->prepare(
            'INSERT INTO parking_sessions (plate, type, entry_at)
             VALUES (:plate, :type, :entry_at)'
        );

        $stmt->execute([
            ':plate' => $session->plate(),
            ':type' => $session->type(),
            ':entry_at' => $session->entryAt()->format(DATE_ATOM),
        ]);

        $id = (int) $this->connection->lastInsertId();

        return new ParkingSession(
            $id,
            $session->plate(),
            $session->type(),
            $session->entryAt()
        );
    }

    public function findOpenByPlate(string $plate): ?ParkingSession
    {
        $stmt = $this->connection->prepare(
            'SELECT * FROM parking_sessions
             WHERE plate = :plate AND exit_at IS NULL
             ORDER BY entry_at DESC LIMIT 1'
        );

        $stmt->execute([':plate' => $plate]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function update(ParkingSession $session): void
    {
        $stmt = $this->connection->prepare(
            'UPDATE parking_sessions
             SET exit_at = :exit_at, amount = :amount
             WHERE id = :id'
        );

        $stmt->execute([
            ':exit_at' => $session->exitAt()?->format(DATE_ATOM),
            ':amount' => $session->amount(),
            ':id' => $session->id(),
        ]);
    }

    public function findClosed(): array
    {
        $stmt = $this->connection->query(
            'SELECT * FROM parking_sessions WHERE exit_at IS NOT NULL'
        );

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map([$this, 'hydrate'], $rows);
    }

    private function hydrate(array $row): ParkingSession
    {
        $type = VehicleType::from($row['type']);

        return new ParkingSession(
            (int) $row['id'],
            $row['plate'],
            $type,
            new DateTimeImmutable($row['entry_at']),
            $row['exit_at'] !== null ? new DateTimeImmutable($row['exit_at']) : null,
            $row['amount'] !== null ? (float) $row['amount'] : null
        );
    }
}
