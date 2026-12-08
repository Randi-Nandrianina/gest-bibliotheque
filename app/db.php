<?php
// Connexion SQLite + création du schéma + compte admin par défaut.
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;

    $pdo = new PDO('sqlite:' . __DIR__ . '/../data/biblio.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    $pdo->exec("
    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        login TEXT NOT NULL UNIQUE,
        password_hash TEXT NOT NULL,
        role TEXT NOT NULL CHECK (role IN ('admin','bibliothecaire'))
    );
    CREATE TABLE IF NOT EXISTS clients (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nom TEXT NOT NULL,
        prenom TEXT NOT NULL,
        email TEXT UNIQUE,
        telephone TEXT,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP
    );
    CREATE TABLE IF NOT EXISTS livres (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        titre TEXT NOT NULL,
        auteur TEXT NOT NULL,
        isbn TEXT UNIQUE,
        exemplaires INTEGER NOT NULL DEFAULT 1 CHECK (exemplaires >= 0)
    );
    CREATE TABLE IF NOT EXISTS emprunts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        client_id INTEGER NOT NULL REFERENCES clients(id) ON DELETE RESTRICT,
        livre_id INTEGER NOT NULL REFERENCES livres(id) ON DELETE RESTRICT,
        date_emprunt TEXT NOT NULL DEFAULT CURRENT_DATE,
        date_retour_prevue TEXT NOT NULL,
        date_retour TEXT
    );");

    // Comptes de démonstration (à changer !)
    if (!$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()) {
        $st = $pdo->prepare('INSERT INTO users (login, password_hash, role) VALUES (?,?,?)');
        $st->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
        $st->execute(['biblio', password_hash('biblio123', PASSWORD_DEFAULT), 'bibliothecaire']);
    }
    return $pdo;
}
