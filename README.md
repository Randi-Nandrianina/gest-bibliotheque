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

## Base de données
Le schéma est dans `database/schema.sql`, les données de démonstration dans `database/seed.sql`.
Pour repartir de zéro : supprimer `data/biblio.sqlite` puis relancer le serveur (les comptes et les données de démo sont recréés).

## Niveau 2 : boutique (catégories, produits, commandes)
- Rôles : `admin` = gestionnaire (écriture sur produits/catégories, annulation et livraison des commandes) ; `biblio` et les comptes créés via `/register` = utilisateurs (lecture des produits, gestion de leurs propres commandes).
- Commandes : brouillon → validée (le stock est décrémenté) → livrée ; annulation par le gestionnaire (le stock est restitué si la commande était validée).
- Listes `/produits` et `/commandes` : tri par colonne, recherche, filtres et pagination côté serveur, conservés dans l'adresse.
- Test de performance : `php tools/seed_bulk.php 10000` génère 10 000 produits et 10 000 commandes ; le temps de génération de chaque page s'affiche en pied de page.

## Chemin d'une requête (étape 3)
1. Le navigateur envoie `GET /clients` au serveur PHP, qui exécute `public/index.php`.
2. Flight trouve la route `GET /clients`, vérifie la session, interroge SQLite via `db()`.
3. La route rend la vue `views/clients/list.php` dans `views/layout.php` et renvoie le HTML.

## Structure
- `public/index.php` : routes (point d'entrée)
- `app/db.php` : connexion, schéma, comptes par défaut
- `app/helpers.php` : échappement, session/rôles, CSRF
- `views/` : gabarits HTML
- `app/routes_catalogue.php` : catégories et produits
- `app/routes_commandes.php` : commandes et lignes
- `database/` : `schema.sql` et `seed.sql`
- `tools/seed_bulk.php` : génération de données de test
- `data/biblio.sqlite` : base créée automatiquement (ignorée par Git)

## Fonctionnalités
- Clients : liste, recherche, création, modification, fiche avec historique, suppression (admin)
- Livres : liste avec disponibilité, recherche, création, modification, suppression (admin)
- Emprunts : durée 14 jours, contrôle de disponibilité côté serveur, retour, filtres (en cours / en retard / rendus)
- Tableau de bord : clients, livres, emprunts en cours, retards
- Sécurité : mots de passe hachés, jetons CSRF, requêtes préparées, échappement HTML, rôles
