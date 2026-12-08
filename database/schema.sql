
PRAGMA foreign_keys = ON;

CREATE TABLE clients (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL COLLATE NOCASE UNIQUE,
    telephone TEXT,
    adresse TEXT,
    date_inscription TEXT NOT NULL DEFAULT CURRENT_DATE,
    actif INTEGER NOT NULL DEFAULT 1
        CHECK (actif IN (0, 1))
);

CREATE TABLE roles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE,
    description TEXT
);

CREATE TABLE utilisateurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id INTEGER UNIQUE,
    nom TEXT NOT NULL,
    email TEXT NOT NULL COLLATE NOCASE UNIQUE,
    password_hash TEXT NOT NULL,
    role_id INTEGER NOT NULL,
    actif INTEGER NOT NULL DEFAULT 1
        CHECK (actif IN (0, 1)),
    date_creation TEXT NOT NULL DEFAULT CURRENT_DATE,

    FOREIGN KEY (client_id) REFERENCES clients(id),
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE auteurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT,
    nationalite TEXT,
    biographie TEXT
);

CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE,
    description TEXT
);

CREATE TABLE livres (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titre TEXT NOT NULL,
    isbn TEXT UNIQUE,
    auteur_id INTEGER NOT NULL,
    categorie_id INTEGER NOT NULL,
    annee_publication INTEGER,
    maison_edition TEXT,
    description TEXT,
    couverture TEXT,
    actif INTEGER NOT NULL DEFAULT 1
        CHECK (actif IN (0, 1)),

    FOREIGN KEY (auteur_id) REFERENCES auteurs(id),
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
);

CREATE TABLE exemplaires (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    livre_id INTEGER NOT NULL,
    code_inventaire TEXT NOT NULL UNIQUE,
    etat TEXT NOT NULL DEFAULT 'disponible'
        CHECK (etat IN (
            'disponible',
            'emprunte',
            'endommage',
            'perdu'
        )),
    date_acquisition TEXT DEFAULT CURRENT_DATE,

    FOREIGN KEY (livre_id) REFERENCES livres(id)
);

CREATE TABLE emprunts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id INTEGER NOT NULL,
    exemplaire_id INTEGER NOT NULL,
    date_demande TEXT NOT NULL DEFAULT CURRENT_DATE,
    date_emprunt TEXT,
    date_retour_prevue TEXT,
    date_retour_effective TEXT,

    statut TEXT NOT NULL DEFAULT 'en_attente'
        CHECK (statut IN (
            'en_attente',
            'en_cours',
            'retourne',
            'refuse',
            'annule'
        )),

    FOREIGN KEY (client_id) REFERENCES clients(id),
    FOREIGN KEY (exemplaire_id) REFERENCES exemplaires(id),

    CHECK (
        statut NOT IN ('en_cours', 'retourne')
        OR (
            date_emprunt IS NOT NULL
            AND date_retour_prevue IS NOT NULL
        )
    ),

    CHECK (
        statut <> 'retourne'
        OR date_retour_effective IS NOT NULL
    )
);

CREATE UNIQUE INDEX emprunt_actif_unique
ON emprunts(exemplaire_id)
WHERE statut = 'en_cours';

CREATE INDEX idx_livres_titre ON livres(titre);

CREATE INDEX idx_emprunts_client ON emprunts(client_id);

CREATE INDEX idx_emprunts_retour ON emprunts(date_retour_prevue);
