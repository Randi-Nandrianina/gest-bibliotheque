# Gestion de bibliothèque (FlightPHP + SQLite)

## Installation
```bash
php -v && composer -V
php -m | findstr /i sqlite      # Windows (Linux/macOS : php -m | grep -i sqlite)
composer install
php -S localhost:8000 -t public
```
Ouvrir http://localhost:8000/hello (test Flight), puis http://localhost:8000/

## Comptes de démonstration
| login  | mot de passe | rôle           |
|--------|--------------|----------------|
| admin  | admin123     | admin          |
| biblio | biblio123    | bibliothecaire |

Seul l'**admin** peut supprimer un client.

## Chemin d'une requête (étape 3)
1. Le navigateur envoie `GET /clients` au serveur PHP, qui exécute `public/index.php`.
2. Flight trouve la route `GET /clients`, vérifie la session, interroge SQLite via `db()`.
3. La route rend la vue `views/clients/list.php` dans `views/layout.php` et renvoie le HTML.

## Structure
- `public/index.php` : routes (point d'entrée)
- `app/db.php` : connexion, schéma, comptes par défaut
- `app/helpers.php` : échappement, session/rôles, CSRF
- `views/` : gabarits HTML
- `data/biblio.sqlite` : base créée automatiquement (ignorée par Git)

## Fonctionnalités
- Clients : liste, recherche, création, modification, fiche avec historique, suppression (admin)
- Livres : liste avec disponibilité, recherche, création, modification, suppression (admin)
- Emprunts : durée 14 jours, contrôle de disponibilité côté serveur, retour, filtres (en cours / en retard / rendus)
- Tableau de bord : clients, livres, emprunts en cours, retards
- Sécurité : mots de passe hachés, jetons CSRF, requêtes préparées, échappement HTML, rôles
