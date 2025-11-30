<?php

declare(strict_types=1);

namespace Jhonatan\CleancodeSolidParking\Infrastructure\Persistence;

use PDO;
use PDOException;

final class SQLiteConnection
{
    private const DB_PATH = __DIR__ . '/../../../database/parking.db';

    public static function create(): PDO
    {
        $dsn = 'sqlite:' . self::DB_PATH;

        $pdo = new PDO($dsn);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        self::migrate($pdo);

        return $pdo;
    }

    private static function migrate(PDO $pdo): void
    {
        $sql = <<<SQL
CREATE TABLE IF NOT EXISTS parking_sessions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    plate TEXT NOT NULL,
    type TEXT NOT NULL,
    entry_at TEXT NOT NULL,
    exit_at TEXT NULL,
    amount REAL NULL
);
SQL;

        $pdo->exec($sql);
    }
}
