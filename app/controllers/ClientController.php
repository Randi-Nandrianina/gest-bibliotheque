
<?php

require_once __DIR__ . '/../models/Client.php';

class ClientController
{
    // Afficher la liste des adherents
    public static function index(): void
    {
        $page = filter_var(
            $_GET['page'] ?? 1,
            FILTER_VALIDATE_INT
        );

        $page = $page === false ? 1 : max(1, $page);

        $limit = 5;

        $totalClients = Client::count();

        $totalPages = max(
            1,
            (int) ceil($totalClients / $limit)
        );

        $page = min($page, $totalPages);

        $offset = ($page - 1) * $limit;

        $clients = Client::getAll($limit, $offset);

        $titre = 'Gestion des adherents';

        require __DIR__ . '/../views/clients/index.php';
    }

    // Afficher le detail d'un adherent
    public static function show($id): void
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id < 1) {
            \Flight::notFound();
            return;
        }

        $client = Client::findById($id);

        if ($client === null) {
            \Flight::notFound();
            return;
        }

        $titre = 'Detail de l\'adherent';

        require __DIR__ . '/../views/clients/show.php';
    }
}
