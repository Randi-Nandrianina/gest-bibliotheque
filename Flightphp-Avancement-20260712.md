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
| 1 | Organisation du binôme | En cours| … |
| 2 | Environnement installé | Terminé| … |
| 3 | Premier « Hello » avec Flight | Terminé| … |
| 4 | Cahier des charges lu et note de recherche commencée | En cours| … |
| 5 | Modèle de données et base SQLite | À faire | … |
| 6 | Première entité de bout en bout (clients) | À faire | … |
| 7 | Authentification et rôles | À faire | … |
| 8 | Maquettes et retours visuels | À faire | … |
| 9 | Jalon de fin de séance | À faire | … |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [X] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [ ] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :**
- ETU 4341 : préparation de la structure du projet, configuration de l'environnement de développement et installation de FlightPHP.
- ETU 4165 : organisation du dépôt GitHub, préparation de la documentation et définition des fonctionnalités.
- Les deux membres : choix du contexte de gestion de bibliothèque, choix du nom Biblio, rédaction du cahier des charges, définition des règles de travail et répartition des tâches.

**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.5)
- [x] Composer installé (version :2.9.5)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :**
Aucune difficulté rencontrées car tous les outils et prérequis nécessaires étaient déjà installés et configurés sur les ordinateurs des deux membres.

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [ ] Choix de départ : minimal / squelette (barrer la mention inutile)
- [ ] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**
Le navigateur envoie une requête HTTP au serveur lorsque l'utilisateur accède à l'adresse http://localhost:8000.
FlightPHP reçoit cette requête, identifie la route correspondante et exécute la fonction associée.
Le serveur renvoie une réponse au navigateur, qui affiche le message « Bienvenue sur Biblio ! ».
…

---

## Étape 4 : Cahier des charges et note de recherche

- [ ] Cahier des charges lu par les deux membres
- [ ] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [ ] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| … | … | … | … | … |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| … | … | … |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**
Pour notre application de gestion de bibliothèque Biblio, nous avons retenu huit entités principales :

| Entité | Description |
|---|---|
| `clients` | Gestion des informations des adhérents de la bibliothèque. |
| `livres` | Gestion des informations bibliographiques des livres. |
| `auteurs` | Gestion des auteurs associés aux livres. |
| `categories` | Classification des livres par domaine. |
| `exemplaires` | Gestion des différentes copies physiques d'un livre. |
| `emprunts` | Gestion des demandes, des emprunts et des retours. |
| `utilisateurs` | Gestion des comptes et des informations de connexion. |
| `roles` | Gestion des différents niveaux d'autorisation. |…

| Fichier | Rôle |
|---|---|
| `database/schema.sql` | Création des tables, des relations et des contraintes. |
| `database/seed.sql` | Insertion des données de démonstration. |
| `database/init.php` | Automatisation de la création et de l'initialisation de la base. |
| `database/biblio.sqlite` | Fichier contenant la base de données SQLite. |
| `app/config/database.php` | Configuration de la connexion PDO. |

**Difficultés rencontrées :**
Aucune difficulté technique majeure n'a été rencontrée lors de cette étape.

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [ ] | … | … |
| Pagination | [ ] | … | … |
| Détail | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | … |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [ ] | … | … |
| Connexion avec mot de passe haché | [ ] | … | … |
| Déconnexion | [ ] | … | … |
| Protection des pages selon le rôle | [ ] | … | … |
| Contrôle des droits sur chaque route | [ ] | … | … |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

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
