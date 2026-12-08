# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) |Randi-Nandrianina |
| ETU 1 (numéro étudiant du membre 1) | 4165 |
| Membre 2 (nom, prénom) |Herizoleo|
| ETU 2 (numéro étudiant du membre 2) | 4341 |
| Contexte choisi (gargote, papeterie, autre) |Gestion Bibliotheque|
| Nom du projet | gest-bibliotheque|
| Adresse du dépôt Git |https://github.com/Randi-Nandrianina/gest-bibliotheque.git|

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Fait | … |
| 2 | Environnement installé | Fait | … |
| 3 | Premier « Hello » avec Flight | Fait | … |
| 4 | Cahier des charges lu et note de recherche commencée | Fait | … |
| 5 | Modèle de données et base SQLite | Fait | … |
| 6 | Première entité de bout en bout (clients) | Fait | … |
| 7 | Authentification et rôles | Fait | … |
| 8 | Maquettes et retours visuels | Fait | … |
| 9 | Jalon de fin de séance | Fait | … |


---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis : **Gestion de bibliothèque** (clients, livres, emprunts)
- [ ] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (`vendor/`, `data/*.sqlite`)
- [x] Règles de travail écrites (ci-dessous)

**Règles de travail :**
- `main` reste toujours fonctionnelle ; une branche par fonctionnalité (`feature/clients`, `feature/livres`, `feature/emprunts`).
- Messages de commit à l'infinitif : « Ajouter la recherche de livres ».
- Pas de commit direct sur `main` : fusion après relecture par l'autre membre.
- Ne jamais versionner `vendor/` ni `data/biblio.sqlite`.

**Répartition du travail pour cette étape :** Membre A : dépôt Git + règles. Membre B : installation de l'environnement. Relecture croisée.

**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [x] PHP installé (version : … ; minimum requis 8.1, voir `php -v`)
- [x] Composer installé (version : … ; voir `composer -V`)
- [x] Extension `pdo_sqlite` présente (`php -m | findstr /i sqlite` sous Windows)
- [x] Environnement comparable chez les deux membres

**Difficultés rencontrées et solutions :**
- `grep` n'existe pas sous Windows → utiliser `findstr /i sqlite`.
- Si `pdo_sqlite` manque : `php --ini` pour trouver le `php.ini`, puis retirer le `;` devant `extension=pdo_sqlite` et `extension=sqlite3`.

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé (`composer install`, `flightphp/core ^3.0`)
- [x] Première route : `GET /hello` affiche « Hello Flight ! »
- [x] Choix de départ : **minimal** (structure écrite à la main) ~~squelette~~
- [x] Rôle des dossiers compris :
  - `public/index.php` : point d'entrée et routes
  - `app/db.php` : connexion SQLite, schéma, comptes de démonstration
  - `app/helpers.php` : échappement, session/rôles, CSRF, rendu des pages
  - `views/` : gabarits HTML (`layout.php` = cadre commun)
  - `data/` : base `biblio.sqlite` (créée automatiquement)
  - `vendor/` : bibliothèques Composer

**Chemin d'une requête, en 3 lignes :**
1. Le navigateur envoie `GET /clients` au serveur PHP (`php -S localhost:8000 -t public`), qui exécute `public/index.php`.
2. Flight trouve la route, vérifie la session (`require_login()`), interroge SQLite via `db()`.
3. La vue `views/clients/list.php` est rendue dans `views/layout.php` et le HTML est renvoyé.

---

## Étape 4 : Cahier des charges et note de recherche
- [x] Cahier des charges lu
- [x] Note de recherche commencée

**Exigences retenues :**
- Gérer clients, livres et emprunts ; deux rôles (admin, bibliothécaire).
- Seul l'admin supprime (clients, livres).
- Un livre n'est empruntable que s'il reste un exemplaire disponible.
- Durée d'emprunt : 14 jours ; suivi des retards.

---

## Étape 5 : Modèle de données et base SQLite

- [x] Tables créées automatiquement par `app/db.php`
- [x] Clés étrangères activées (`PRAGMA foreign_keys = ON`)
- [x] Comptes de démonstration insérés au premier lancement

```
users    (id, login UNIQUE, password_hash, role ∈ {admin, bibliothecaire})
clients  (id, nom, prenom, email UNIQUE, telephone, created_at)
livres   (id, titre, auteur, isbn UNIQUE, exemplaires ≥ 0)
emprunts (id, client_id → clients, livre_id → livres,
          date_emprunt, date_retour_prevue, date_retour NULL)
```

Relations : un client a plusieurs emprunts ; un livre a plusieurs emprunts. `ON DELETE RESTRICT` empêche de supprimer un client ou un livre qui a des emprunts.
Disponibilité d'un livre = `exemplaires` − nombre d'emprunts avec `date_retour IS NULL`.

---

## Étape 6 : Entité clients de bout en bout

| Action | Route | Vue |
|---|---|---|
| Liste + recherche | `GET /clients` | `clients/list.php` |
| Formulaire de création | `GET /clients/new` | `clients/form.php` |
| Créer | `POST /clients` | redirection `/clients` |
| Fiche + historique | `GET /clients/@id` | `clients/show.php` |
| Formulaire de modification | `GET /clients/@id/edit` | `clients/form.php` |
| Modifier | `POST /clients/@id` | redirection `/clients` |
| Supprimer (admin) | `POST /clients/@id/delete` | redirection `/clients` |

Validation : nom et prénom obligatoires ; email unique (message d'erreur sinon).
Les livres (`/livres`) et emprunts (`/emprunts`) suivent le même schéma.

---

## Étape 7 : Authentification et rôles

- [x] Connexion `POST /login` : `password_verify`, `session_regenerate_id(true)`
- [x] Déconnexion `GET /logout`
- [x] `require_login()` sur chaque route ; `require_login('admin')` sur les suppressions
- [x] Protection CSRF sur tous les formulaires POST

| login | mot de passe | rôle | droits |
|---|---|---|---|
| admin | admin123 | admin | tout, y compris supprimer |
| biblio | biblio123 | bibliothecaire | tout sauf supprimer |

Point d'attention : changer ces mots de passe avant tout usage réel.

---

## Étape 8 : Maquettes et retours visuels


| Bibliothèque  Accueil Clients Livres Emprunts   admin  Déco |
| Tableau de bord                                               |
| [ 12 clients ] [ 40 livres ] [ 5 en cours ] [ 1 en retard ]   |


| Clients      [Rechercher…] [Chercher]  [+ Nouveau client]     |
| Nom      Prénom   Email          Téléphone   Actions          |
| Rakoto   Jean     jean@mail.mg   034…        Modifier Suppr.  |

| Emprunts   Tous | En cours | En retard | Rendus               |
| [Client ▾] [Livre disponible ▾] [Emprunter]                   |
| Client   Livre     Emprunté   À rendre   Statut   [Retour]    |

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
