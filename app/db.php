<?php
// Connexion SQLite. Le schéma vient de database/schema.sql, les données de démo de database/seed.sql.
// Pour repartir de zéro : supprimer data/biblio.sqlite, la base est recréée au prochain accès.
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;

    $dir = __DIR__ . '/../data';
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    $pdo = new PDO('sqlite:' . $dir . '/biblio.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    $pdo->exec(file_get_contents(__DIR__ . '/../database/schema.sql'));

    // Base neuve (aucun utilisateur) : comptes de démonstration + données de démo
    if (!$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()) {
        $st = $pdo->prepare('INSERT INTO users (login, password_hash, role) VALUES (?,?,?)');
        $st->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
        $st->execute(['biblio', password_hash('biblio123', PASSWORD_DEFAULT), 'bibliothecaire']);
        $pdo->exec(file_get_contents(__DIR__ . '/../database/seed.sql'));
    }
    return $pdo;
}
