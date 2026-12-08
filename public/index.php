<?php
$GLOBALS['t0'] = microtime(true);   // pour afficher le temps de génération en pied de page
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/helpers.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
Flight::set('flight.views.path', __DIR__ . '/../views');

Flight::map('notFound', function () {
    http_response_code(404);
    page('404', [], 'Page introuvable');
});

// ---------- Accueil / Hello ----------
Flight::route('GET /', function () {
    require_login();
    page('home', ['stats' => [
        'clients'  => db()->query('SELECT COUNT(*) FROM clients')->fetchColumn(),
        'livres'   => db()->query('SELECT COUNT(*) FROM livres')->fetchColumn(),
        'emprunts' => db()->query('SELECT COUNT(*) FROM emprunts WHERE date_retour IS NULL')->fetchColumn(),
        'retards'  => db()->query("SELECT COUNT(*) FROM emprunts WHERE date_retour IS NULL AND date_retour_prevue < date('now')")->fetchColumn(),
    ]], 'Accueil');
});
Flight::route('GET /hello', fn() => print('Hello Flight !'));

// ---------- Authentification ----------
Flight::route('GET /login', fn() => page('login', ['erreur' => null], 'Connexion'));
Flight::route('POST /login', function () {
    check_csrf();
    $d = Flight::request()->data;
    $st = db()->prepare('SELECT * FROM users WHERE login = ?');
    $st->execute([$d->login]);
    $u = $st->fetch();
    if ($u && password_verify($d->password, $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'login' => $u['login'], 'role' => $u['role']];
        Flight::redirect('/');
    } else {
        page('login', ['erreur' => 'Identifiants incorrects.'], 'Connexion');
    }
});
Flight::route('GET /logout', function () { session_destroy(); Flight::redirect('/login'); });

Flight::route('GET /register', fn() => page('register', ['erreur' => null, 'login' => ''], 'Inscription'));
Flight::route('POST /register', function () {
    check_csrf();
    $d = Flight::request()->data;
    $login = trim((string)$d->login);
    $pw = (string)$d->password;
    $erreur = null;
    if (!preg_match('/^[A-Za-z0-9_.-]{3,30}$/', $login)) {
        $erreur = 'Identifiant : 3 à 30 caractères (lettres, chiffres, _ . -).';
    } elseif (strlen($pw) < 8) {
        $erreur = 'Mot de passe : 8 caractères minimum.';
    } elseif ($pw !== (string)$d->password2) {
        $erreur = 'Les deux mots de passe sont différents.';
    } else {
        try {   // un nouvel inscrit a toujours le rôle le plus faible (utilisateur)
            db()->prepare('INSERT INTO users (login, password_hash, role) VALUES (?,?,?)')
                ->execute([$login, password_hash($pw, PASSWORD_DEFAULT), 'bibliothecaire']);
            $id = (int)db()->lastInsertId();
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => $id, 'login' => $login, 'role' => 'bibliothecaire'];
            return Flight::redirect('/');
        } catch (PDOException $ex) {
            $erreur = 'Cet identifiant est déjà pris.';
        }
    }
    page('register', ['erreur' => $erreur, 'login' => $login], 'Inscription');
});

// ---------- Clients (CRUD complet) ----------
Flight::route('GET /clients', function () {
    require_login();
    $q = trim(Flight::request()->query->q ?? '');
    $st = db()->prepare("SELECT * FROM clients WHERE nom LIKE :q OR prenom LIKE :q OR email LIKE :q ORDER BY nom");
    $st->execute([':q' => "%$q%"]);
    page('clients/list', ['clients' => $st->fetchAll(), 'q' => $q], 'Clients');
});
Flight::route('GET /clients/new', function () {
    require_login();
    page('clients/form', ['c' => ['id'=>null,'nom'=>'','prenom'=>'','email'=>'','telephone'=>''], 'erreur' => null], 'Nouveau client');
});
Flight::route('POST /clients', function () {
    require_login(); check_csrf();
    $d = Flight::request()->data;
    if (!trim($d->nom) || !trim($d->prenom)) {
        return page('clients/form', ['c' => (array)$d->getData(), 'erreur' => 'Nom et prénom obligatoires.'], 'Nouveau client');
    }
    try {
        db()->prepare('INSERT INTO clients (nom, prenom, email, telephone) VALUES (?,?,?,?)')
            ->execute([trim($d->nom), trim($d->prenom), $d->email ?: null, $d->telephone]);
        Flight::redirect('/clients');
    } catch (PDOException $ex) {
        page('clients/form', ['c' => (array)$d->getData(), 'erreur' => 'Cet email existe déjà.'], 'Nouveau client');
    }
});
Flight::route('GET /clients/@id/edit', function ($id) {
    require_login();
    $st = db()->prepare('SELECT * FROM clients WHERE id = ?'); $st->execute([$id]);
    $c = $st->fetch() ?: Flight::halt(404, 'Client introuvable');
    page('clients/form', ['c' => $c, 'erreur' => null], 'Modifier le client');
});
// Fiche client + historique de ses emprunts
Flight::route('GET /clients/@id', function ($id) {
    require_login();
    $st = db()->prepare('SELECT * FROM clients WHERE id = ?'); $st->execute([$id]);
    $c = $st->fetch() ?: Flight::halt(404, 'Client introuvable');
    $st = db()->prepare('SELECT e.*, l.titre FROM emprunts e JOIN livres l ON l.id = e.livre_id
                         WHERE e.client_id = ? ORDER BY e.date_emprunt DESC, e.id DESC');
    $st->execute([$id]);
    page('clients/show', ['c' => $c, 'emprunts' => $st->fetchAll()], 'Client');
});
Flight::route('POST /clients/@id', function ($id) {
    require_login(); check_csrf();
    $d = Flight::request()->data;
    $c = array_merge((array)$d->getData(), ['id' => (int)$id]);
    if (!trim($d->nom) || !trim($d->prenom)) {
        return page('clients/form', ['c' => $c, 'erreur' => 'Nom et prénom obligatoires.'], 'Modifier le client');
    }
    try {
        db()->prepare('UPDATE clients SET nom=?, prenom=?, email=?, telephone=? WHERE id=?')
            ->execute([trim($d->nom), trim($d->prenom), $d->email ?: null, $d->telephone, $id]);
    } catch (PDOException $ex) {
        return page('clients/form', ['c' => $c, 'erreur' => 'Cet email existe déjà.'], 'Modifier le client');
    }
    Flight::redirect('/clients');
});
Flight::route('POST /clients/@id/delete', function ($id) {
    require_login('admin'); check_csrf();   // réservé à l'admin
    try {
        db()->prepare('DELETE FROM clients WHERE id = ?')->execute([$id]);
    } catch (PDOException $e) {
        Flight::halt(409, 'Suppression impossible : ce client a des emprunts ou des commandes.');
    }
    Flight::redirect('/clients');
});

// ---------- Livres (CRUD complet) ----------
Flight::route('GET /livres', function () {
    require_login();
    $q = trim(Flight::request()->query->q ?? '');
    $st = db()->prepare("SELECT l.*, l.exemplaires - (SELECT COUNT(*) FROM emprunts e
                           WHERE e.livre_id = l.id AND e.date_retour IS NULL) AS disponibles
                         FROM livres l
                         WHERE l.titre LIKE :q OR l.auteur LIKE :q OR l.isbn LIKE :q
                         ORDER BY l.titre");
    $st->execute([':q' => "%$q%"]);
    page('livres/list', ['livres' => $st->fetchAll(), 'q' => $q, 'erreur' => null], 'Livres');
});
Flight::route('POST /livres', function () {
    require_login(); check_csrf();
    $d = Flight::request()->data;
    $erreur = null;
    if (!trim($d->titre) || !trim($d->auteur)) {
        $erreur = 'Titre et auteur obligatoires.';
    } else {
        try {
            db()->prepare('INSERT INTO livres (titre, auteur, isbn, exemplaires) VALUES (?,?,?,?)')
                ->execute([trim($d->titre), trim($d->auteur), trim($d->isbn) ?: null, max(0, (int)$d->exemplaires)]);
            return Flight::redirect('/livres');
        } catch (PDOException $ex) {
            $erreur = 'Cet ISBN existe déjà.';
        }
    }
    $livres = db()->query('SELECT l.*, l.exemplaires - (SELECT COUNT(*) FROM emprunts e
                WHERE e.livre_id = l.id AND e.date_retour IS NULL) AS disponibles FROM livres l ORDER BY titre')->fetchAll();
    page('livres/list', ['livres' => $livres, 'q' => '', 'erreur' => $erreur], 'Livres');
});
Flight::route('GET /livres/@id/edit', function ($id) {
    require_login();
    $st = db()->prepare('SELECT * FROM livres WHERE id = ?'); $st->execute([$id]);
    $l = $st->fetch() ?: Flight::halt(404, 'Livre introuvable');
    page('livres/form', ['l' => $l, 'erreur' => null], 'Modifier le livre');
});
Flight::route('POST /livres/@id', function ($id) {
    require_login(); check_csrf();
    $d = Flight::request()->data;
    $l = array_merge((array)$d->getData(), ['id' => (int)$id]);
    if (!trim($d->titre) || !trim($d->auteur)) {
        return page('livres/form', ['l' => $l, 'erreur' => 'Titre et auteur obligatoires.'], 'Modifier le livre');
    }
    // On ne peut pas descendre sous le nombre d'exemplaires actuellement empruntés
    $st = db()->prepare('SELECT COUNT(*) FROM emprunts WHERE livre_id = ? AND date_retour IS NULL');
    $st->execute([$id]);
    $enCours = (int)$st->fetchColumn();
    $nb = max(0, (int)$d->exemplaires);
    if ($nb < $enCours) {
        return page('livres/form', ['l' => $l, 'erreur' => "Impossible : $enCours exemplaire(s) sont actuellement empruntés."], 'Modifier le livre');
    }
    try {
        db()->prepare('UPDATE livres SET titre=?, auteur=?, isbn=?, exemplaires=? WHERE id=?')
            ->execute([trim($d->titre), trim($d->auteur), trim($d->isbn) ?: null, $nb, $id]);
    } catch (PDOException $ex) {
        return page('livres/form', ['l' => $l, 'erreur' => 'Cet ISBN existe déjà.'], 'Modifier le livre');
    }
    Flight::redirect('/livres');
});
Flight::route('POST /livres/@id/delete', function ($id) {
    require_login('admin'); check_csrf();
    try {
        db()->prepare('DELETE FROM livres WHERE id = ?')->execute([$id]);
    } catch (PDOException $e) {
        Flight::halt(409, 'Suppression impossible : ce livre a des emprunts.');
    }
    Flight::redirect('/livres');
});

// ---------- Emprunts ----------
Flight::route('GET /emprunts', function () {
    require_login();
    $statut = Flight::request()->query->statut ?? '';
    $where = match ($statut) {
        'cours'  => 'WHERE e.date_retour IS NULL',
        'retard' => "WHERE e.date_retour IS NULL AND e.date_retour_prevue < date('now')",
        'rendu'  => 'WHERE e.date_retour IS NOT NULL',
        default  => '',
    };
    $emprunts = db()->query("
        SELECT e.*, c.nom, c.prenom, l.titre FROM emprunts e
        JOIN clients c ON c.id = e.client_id JOIN livres l ON l.id = e.livre_id
        $where
        ORDER BY e.date_retour IS NOT NULL, e.date_retour_prevue")->fetchAll();
    page('emprunts/list', [
        'emprunts' => $emprunts,
        'statut'   => $statut,
        'erreur'   => null,
        'clients'  => db()->query('SELECT id, nom, prenom FROM clients ORDER BY nom')->fetchAll(),
        // livres disponibles = exemplaires - emprunts en cours
        'livres'   => db()->query("SELECT l.id, l.titre FROM livres l
            WHERE l.exemplaires > (SELECT COUNT(*) FROM emprunts e WHERE e.livre_id=l.id AND e.date_retour IS NULL)
            ORDER BY l.titre")->fetchAll(),
    ], 'Emprunts');
});
Flight::route('POST /emprunts', function () {
    require_login(); check_csrf();
    $d = Flight::request()->data;
    $pdo = db();
    // Contrôles côté serveur : client existant, livre disponible
    $st = $pdo->prepare('SELECT COUNT(*) FROM clients WHERE id = ?'); $st->execute([$d->client_id]);
    if (!$st->fetchColumn()) Flight::halt(400, 'Client invalide.');
    $st = $pdo->prepare('SELECT l.exemplaires - (SELECT COUNT(*) FROM emprunts e WHERE e.livre_id = l.id AND e.date_retour IS NULL)
                         FROM livres l WHERE l.id = ?');
    $st->execute([$d->livre_id]);
    $dispo = $st->fetchColumn();
    if ($dispo === false) Flight::halt(400, 'Livre invalide.');
    if ((int)$dispo < 1) Flight::halt(409, 'Aucun exemplaire disponible pour ce livre.');
    $pdo->prepare("INSERT INTO emprunts (client_id, livre_id, date_retour_prevue) VALUES (?,?, date('now','+14 days'))")
        ->execute([$d->client_id, $d->livre_id]);
    Flight::redirect('/emprunts');
});
Flight::route('POST /emprunts/@id/retour', function ($id) {
    require_login(); check_csrf();
    db()->prepare("UPDATE emprunts SET date_retour = date('now') WHERE id = ? AND date_retour IS NULL")->execute([$id]);
    Flight::redirect('/emprunts');
});

require __DIR__ . '/../app/routes_catalogue.php';   // catégories + produits
require __DIR__ . '/../app/routes_commandes.php';   // commandes + lignes

Flight::start();
