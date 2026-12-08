# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | … |
| ETU 1 (numéro étudiant du membre 1) | … |
| Membre 2 (user git) | … |
| ETU 2 (numéro étudiant du membre 2) | … |
| Contexte choisi (gargote, papeterie, autre) | … |
| Nom du projet | … |
| Adresse du dépôt Git | … |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [x] Inscription (`/register`), connexion et déconnexion fonctionnent (mot de passe haché avec `password_hash`)
- [x] Les rôles et la protection des routes fonctionnent (`require_login()` / `require_login('admin')`)
- [x] Les clients : liste, détail (`/clients/@id`), création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `database/schema.sql` et `database/seed.sql` (supprimer `data/biblio.sqlite`, relancer)
- [x] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :**
- *Corrigés dans cette version* : l'inscription n'existait pas ; le schéma était écrit dans `db.php` et il n'y avait pas de `seed.sql` ; la modification d'un client n'était pas validée (nom/prénom vides, email en double) ; le README utilisait `grep` (inexistant sous Windows) ; le cookie de session n'avait ni `HttpOnly` ni `SameSite`.
- *Restent à traiter* : la déconnexion se fait en `GET /logout` (un lien externe pourrait déconnecter l'utilisateur ; passer en `POST` avec jeton CSRF) ; pas de limitation des essais de connexion ; pas de page pour changer son mot de passe (étape 7) ; pas de messages de confirmation après une action (étape 8).

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | Code écrit, à tester | … |
| 2 | Commandes et lignes de commande | Code écrit, à tester | … |
| 3 | Tri, recherche et filtres | Code écrit, à tester | … |
| 4 | Formulaires complets | À faire | … |
| 5 | Suppression logique et suppression définitive | À faire | … |
| 6 | Tableau de bord | À faire | … |
| 7 | Profil et paramètres | À faire | … |
| 8 | Navigation et retours à l'utilisateur | À faire | … |
| 9 | Design finalisé | À faire | … |
| 10 | Jalon final et démonstration | À faire | … |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma (`categories`, `products` dans `database/schema.sql`) | [x] | … | … |
| Liste des produits avec leur catégorie (`GET /produits`) | [x] | … | … |
| Détail d'un produit (`GET /produits/@id`) | [x] | … | … |
| Création et modification d'un produit (prix, stock, catégorie) (`/produits/new`, `/produits/@id/edit`) | [x] | … | … |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x] | … | … |
| *(en plus)* Gestion des catégories : liste, création, modification, suppression (`/categories`) | [x] | … | … |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

- `products.category_id` est une clé étrangère `NOT NULL` vers `categories(id)` avec `ON DELETE RESTRICT` : un produit a toujours une catégorie, et on ne peut pas supprimer une catégorie qui contient des produits (la route répond 409 avec un message clair).
- `price INTEGER CHECK (price >= 0)` : le prix est un entier (unité monétaire sans décimales) pour éviter les erreurs d'arrondi des nombres flottants dans les totaux. L'unité affichée se change dans une seule constante, `CURRENCY`, dans `app/helpers.php`.
- `stock INTEGER CHECK (stock >= 0)` : la base elle-même interdit un stock négatif, même si un bug de l'application essayait d'en créer un.
- `categories.name UNIQUE` : pas deux catégories identiques.
- Les contraintes sont aussi vérifiées en PHP (`product_input()`) pour afficher un message lisible ; les `CHECK` SQL sont la dernière barrière.
- Droits : `require_login()` sur la lecture, `require_login('admin')` sur toutes les routes d'écriture ; les boutons « Modifier » et « Nouveau » ne s'affichent qu'au gestionnaire, mais la vérification se fait toujours côté serveur.

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma (`orders`, `order_lines` ; « order » est un mot réservé SQL) | [x] | … | … |
| Création d'une commande avec plusieurs lignes (`GET/POST /commandes/new`, lignes ajoutées par JavaScript) | [x] | … | … |
| Prix unitaire copié dans la ligne (`unit_price`) | [x] | … | … |
| Total de la commande recalculé à chaque modification des lignes (`recalc_total()`) | [x] | … | … |
| Statuts (draft, validated, delivered, cancelled) et changements de statut (`POST /commandes/@id/statut`) | [x] | … | … |
| Liste et détail d'une commande avec le client et les lignes | [x] | … | … |
| Un utilisateur ne modifie que ses propres commandes (`load_order()` : 403 sinon) | [x] | … | … |
| Annulation d'une commande par le gestionnaire | [x] | … | … |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

1. Le total est la somme de `quantité × unit_price` sur toutes les lignes ; `recalc_total()` le recalcule en SQL après chaque ajout, changement de quantité ou suppression de ligne, et le stocke dans `orders.total`.
2. Le prix du produit est copié dans `order_lines.unit_price` au moment de la commande : si le gestionnaire change le prix du produit plus tard, les commandes déjà passées gardent le prix payé et leur total ne change pas.
3. Le total est toujours recalculé par le serveur à partir des lignes, jamais reçu du navigateur, donc il ne peut pas être falsifié.

**Règles métier retenues (à valider avec l'énoncé) :**
- Les lignes ne sont modifiables qu'en brouillon.
- Brouillon → validée (propriétaire ou gestionnaire) ; validée → livrée (gestionnaire) ; annulation par le gestionnaire seulement, depuis brouillon ou validée. Livrée et annulée sont définitives.
- À la validation, le stock est décrémenté (transaction ; refus si stock insuffisant). Annuler une commande validée restitue le stock.
- Un même produit saisi deux fois dans une commande voit ses quantités additionnées (`UNIQUE (order_id, product_id)`).

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

- *Procédure* : connecté en `biblio`, créer une commande (notée n° X). Se déconnecter, créer un second compte via `/register`, puis ouvrir `/commandes/X` ; essayer aussi d'envoyer `POST /commandes/X/statut` avec `to=validated`. Enfin, vérifier que `/commandes` n'affiche pas la commande X à ce second compte.
- *Résultat attendu* : « Accès refusé : cette commande appartient à un autre utilisateur. » (HTTP 403) pour la page et pour le changement de statut ; la commande X est absente de la liste du second compte ; en `admin`, tout est visible.
- *Résultat constaté* : … (à compléter après le test)

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | … | … |
| Recherche textuelle avec délai de déclenchement (400 ms) | [x] | … | … |
| Filtres (statut, date, catégorie) | [x] | … | … |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | … | … |
| Message clair quand aucun résultat ne correspond | [x] | … | … |
| *(en plus)* Pagination côté serveur (20 lignes par page) | [x] | … | … |

Pages concernées : `/produits` (tri nom/catégorie/prix/stock ; filtres catégorie et stock ; recherche nom/description) et `/commandes` (tri n°/client/statut/total/date ; filtres statut et période ; recherche client ou n°).

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

1. Le formulaire (méthode GET) envoie les critères dans l'adresse, par exemple `/commandes?q=rakoto&statut=validated&sort=total&dir=desc` ; le JavaScript le soumet 400 ms après la dernière frappe ou dès qu'on change une liste.
2. La route lit `$_GET`, valide chaque valeur (statut dans une liste, date au format AAAA-MM-JJ, colonne de tri dans une liste blanche) et construit la clause `WHERE` avec des paramètres liés ; seul le nom de colonne du tri est inséré dans le SQL, et il vient d'une liste fixe, donc pas d'injection.
3. SQLite exécute `COUNT(*)` puis `SELECT … ORDER BY … LIMIT 20 OFFSET …` sur toute la table ; la vue réaffiche les critères dans les champs et les liens de tri/pagination reprennent l'adresse (`qs()`), donc la page peut être mise en favori ou partagée.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :**

- *Procédure* : `php tools/seed_bulk.php 10000` (10 000 produits et 10 000 commandes), puis ouvrir `/produits`, `/commandes`, trier par prix, filtrer par catégorie, chercher « Produit test 99 ». Le temps de génération s'affiche en pied de page.
- *Nombre utilisé* : … produits / … commandes
- *Temps constaté* : liste sans filtre … ms ; avec tri … ms ; avec recherche … ms
- *Remarque à vérifier* : les filtres et tris sur colonnes indexées (`category_id`, `status`, `created_at`) doivent rester rapides ; une recherche `LIKE '%texte%'` ne peut pas utiliser d'index et parcourt toute la table, c'est le cas le plus lent à mesurer.
…

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …

---

## Étape 4 : Formulaires complets

- [ ] Message d'erreur affiché près du champ concerné
- [ ] Saisie conservée après une erreur
- [ ] Protection contre le double envoi (bouton désactivé ou jeton)
- [ ] Validation côté serveur au moins aussi stricte que côté client
- [ ] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| … | … | … |

---

## Étape 5 : Suppression logique et suppression définitive

- [ ] Champ `deleted_at` présent sur les entités concernées
- [ ] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [ ] Les listes et les recherches ignorent les lignes supprimées
- [ ] Suppression définitive réservée à l'administrateur
- [ ] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

…

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [ ] | … | … |
| Chiffre d'affaires | [ ] | … | … |
| Commandes en attente | [ ] | … | … |
| Choix de la période | [ ] | … | … |
| Graphique d'évolution adapté à la donnée | [ ] | … | … |
| Totaux identiques à ceux des listes | [ ] | … | … |

**Type de graphique choisi et justification :** …

**Requête SQL principale du tableau de bord (à coller) :**

```sql
…
```

---

## Étape 7 : Profil et paramètres

- [ ] Modification du nom et de l'e-mail
- [ ] Changement de mot de passe avec saisie de l'ancien
- [ ] Aucun champ « rôle » accepté dans une requête de profil
- [ ] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** …

---

## Étape 8 : Navigation et retours à l'utilisateur

- [ ] Fil d'Ariane sur les écrans de détail et de formulaire
- [ ] Retour arrière et rafraîchissement sans perte de contexte
- [ ] Message de succès et d'erreur après chaque action
- [ ] Indicateur de chargement ou retour visuel après une action
- [ ] État « liste vide » avec consigne
- [ ] Aucune trace technique affichée à l'utilisateur
- [ ] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** …

---

## Étape 9 : Design finalisé

- [ ] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [ ] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [ ] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [ ] S'inscrire, puis se connecter
- [ ] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [ ] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [ ] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| … | … | … | … | … |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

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
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
