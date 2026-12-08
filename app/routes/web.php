
<?php

require_once __DIR__ . '/../controllers/ClientController.php';

// Page d'accueil

\Flight::route('GET /', function () {

    echo '<h1>Bienvenue sur Biblio !</h1>';

    echo '<a href="/clients">
            Gérer les adhérents
          </a>';
});

// Liste des adherents

\Flight::route('GET /clients', function () {

    ClientController::index();

});

// Detail d'un adherent

\Flight::route('GET /clients/@id:[0-9]+', function ($id) {

    ClientController::show($id);

});

// Page 404 personnalisee

\Flight::map('notFound', function () {

    \Flight::response()->status(404);

    echo '<h1>404 - Page introuvable</h1>';

    echo '<p>La ressource demandée n\'existe pas.</p>';

    echo '<a href="/clients">
            Retour à la liste des adhérents
          </a>';
});
