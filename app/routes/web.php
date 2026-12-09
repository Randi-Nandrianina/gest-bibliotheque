
<?php

require_once __DIR__ . '/../controllers/ClientController.php';

// Page d'accueil
\Flight::route('GET /', function () {
    echo '<h1>Bienvenue sur Biblio !</h1>';
    echo '<a href="/clients">Gérer les adhérents</a>';
});

// Liste des adherents
\Flight::route('GET /clients', function () {
    ClientController::index();
});

// Formulaire d'ajout
\Flight::route('GET /clients/create', function () {
    ClientController::create();
});

// Enregistrement
\Flight::route('POST /clients/store', function () {
    ClientController::store();
});

// Formulaire de modification
\Flight::route('GET /clients/@id:[0-9]+/edit', function ($id) {
    ClientController::edit($id);
});

// Modification
\Flight::route('POST /clients/@id:[0-9]+/update', function ($id) {
    ClientController::update($id);
});

// Suppression
\Flight::route('POST /clients/@id:[0-9]+/delete', function ($id) {
    ClientController::delete($id);
});

// Detail d'un adherent
\Flight::route('GET /clients/@id:[0-9]+', function ($id) {
    ClientController::show($id);
});

// Page 404 personnalisee
\Flight::map('notFound', function () {
    \Flight::response()
        ->clearBody()
        ->status(404)
        ->write(
            '<h1>404 - Page introuvable</h1>
             <p>La ressource demandée n’existe pas.</p>
             <a href="/clients">Retour aux adhérents</a>'
        )
        ->send();
});
