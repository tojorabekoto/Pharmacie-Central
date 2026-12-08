<?php

declare(strict_types=1);

namespace App\config;

use PDO;
use PDOException;
use Pdo\Sqlite;

class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        if (!extension_loaded('pdo_sqlite')) {
            throw new PDOException('L’extension pdo_sqlite est requise pour ouvrir la base de données.');
        }

        $path = dirname(__DIR__, 2) . '/db/pharmacie.db';
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        // Ouvrir la base existante sans créer de fichier si elle est absente.
        if (class_exists(Sqlite::class, false)) {
            $options[Sqlite::ATTR_OPEN_FLAGS] = Sqlite::OPEN_READWRITE;
        } else {
            $options[PDO::SQLITE_ATTR_OPEN_FLAGS] = PDO::SQLITE_OPEN_READWRITE;
        }

        $connection = new PDO('sqlite:' . $path, null, null, $options);
        $connection->exec('PRAGMA foreign_keys = ON');
        return self::$connection = $connection;
    }
}
