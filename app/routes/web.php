
<?php

require_once __DIR__ . '/../controllers/ClientController.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

// Page d'accueil
\Flight::route('GET /', function () {

    echo '<h1>Bienvenue sur Biblio !</h1>';

    if (!AuthMiddleware::checkPublic()) {
        echo '<a href="/login">Se connecter</a>';
        return;
    }

    echo '<p>Bienvenue, '
        . htmlspecialchars($_SESSION['user']['nom'])
        . '</p>';

    if (in_array(
        $_SESSION['user']['role'],
        ['administrateur', 'gestionnaire'],
        true
    )) {
        echo '<a href="/clients">Gérer les adhérents</a>';
    }

    echo '<form method="POST" action="/logout">
            <input type="hidden" name="csrf_token" value="'
            . htmlspecialchars($_SESSION['csrf_token']) .
            '">
            <button type="submit">Déconnexion</button>
          </form>';
});

// Authentification
\Flight::route('GET /login', function () {
    AuthController::login();
});

\Flight::route('POST /login', function () {
    AuthController::authenticate();
});

\Flight::route('POST /logout', function () {
    AuthController::logout();
});

// Liste des adherents
\Flight::route('GET /clients', function () {

    if (AuthMiddleware::role(['administrateur', 'gestionnaire'])) {
        ClientController::index();
    }
});

// Formulaire d'ajout
\Flight::route('GET /clients/create', function () {

    if (AuthMiddleware::role(['administrateur', 'gestionnaire'])) {
        ClientController::create();
    }
});

// Enregistrement
\Flight::route('POST /clients/store', function () {

    if (AuthMiddleware::role(['administrateur', 'gestionnaire'])) {
        ClientController::store();
    }
});

// Modification
\Flight::route('GET /clients/@id:[0-9]+/edit', function ($id) {

    if (AuthMiddleware::role(['administrateur', 'gestionnaire'])) {
        ClientController::edit($id);
    }
});

\Flight::route('POST /clients/@id:[0-9]+/update', function ($id) {

    if (AuthMiddleware::role(['administrateur', 'gestionnaire'])) {
        ClientController::update($id);
    }
});

// Suppression
\Flight::route('POST /clients/@id:[0-9]+/delete', function ($id) {

    if (AuthMiddleware::role(['administrateur', 'gestionnaire'])) {
        ClientController::delete($id);
    }
});

// Detail
\Flight::route('GET /clients/@id:[0-9]+', function ($id) {

    if (AuthMiddleware::role(['administrateur', 'gestionnaire'])) {
        ClientController::show($id);
    }
});

// Page 404
\Flight::map('notFound', function () {

    \Flight::response()
        ->clearBody()
        ->status(404)
        ->write(
            '<h1>404 - Page introuvable</h1>
             <p>Cette ressource n’existe pas.</p>
             <a href="/">Retour à l’accueil</a>'
        )
        ->send();
});
