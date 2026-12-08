
<?php

function getDatabase(): PDO
{
    static $pdo = null;

    if ($pdo === null) {

        $databasePath = __DIR__ . '/../../database/biblio.sqlite';

        if (!file_exists($databasePath)) {
            throw new RuntimeException(
                'La base de donnees est introuvable.'
            );
        }

        $pdo = new PDO('sqlite:' . $databasePath);

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        $pdo->setAttribute(
            PDO::ATTR_DEFAULT_FETCH_MODE,
            PDO::FETCH_ASSOC
        );

        $pdo->exec('PRAGMA foreign_keys = ON');
    }

    return $pdo;
}
