
<?php

$databasePath = __DIR__ . '/biblio.sqlite';

if (file_exists($databasePath)) {
    exit("La base de donnees existe deja." . PHP_EOL);
}

try {

    $pdo = new PDO('sqlite:' . $databasePath);

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->exec('PRAGMA foreign_keys = ON');

    $schema = file_get_contents(__DIR__ . '/schema.sql');
    $seed = file_get_contents(__DIR__ . '/seed.sql');

    if ($schema === false || $seed === false) {
        throw new RuntimeException(
            'Impossible de lire les fichiers SQL.'
        );
    }

    $pdo->beginTransaction();

    $pdo->exec($schema);
    $pdo->exec($seed);

    $pdo->commit();

    echo "Base de donnees creee avec succes !" . PHP_EOL;
    echo "Tables creees avec succes !" . PHP_EOL;
    echo "Donnees inserees avec succes !" . PHP_EOL;

} catch (Throwable $e) {

    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $pdo = null;

    if (file_exists($databasePath)) {
        unlink($databasePath);
    }

    echo "Erreur : " . $e->getMessage() . PHP_EOL;

    exit(1);
}
