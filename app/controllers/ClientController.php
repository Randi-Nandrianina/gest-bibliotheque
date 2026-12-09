
<?php

require_once __DIR__ . '/../models/Client.php';

class ClientController
{
    // Liste des adherents
    public static function index(): void
    {
        $page = filter_var(
            $_GET['page'] ?? 1,
            FILTER_VALIDATE_INT
        );

        $page = $page === false ? 1 : max(1, $page);

        $limit = 5;
        $totalClients = Client::count();
        $totalPages = max(1, (int) ceil($totalClients / $limit));

        $page = min($page, $totalPages);
        $offset = ($page - 1) * $limit;

        $clients = Client::getAll($limit, $offset);

        $titre = 'Gestion des adhérents';

        $message = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $csrf = self::csrfToken();

        require __DIR__ . '/../views/clients/index.php';
    }

    // Detail d'un adherent
    public static function show($id): void
    {
        $client = Client::findById((int) $id);

        if ($client === null) {
            \Flight::notFound();
            return;
        }

        $titre = 'Détail de l’adhérent';

        require __DIR__ . '/../views/clients/show.php';
    }

    // Formulaire d'ajout
    public static function create(): void
    {
        $titre = 'Ajouter un adhérent';

        $client = [
            'nom' => '',
            'prenom' => '',
            'email' => '',
            'telephone' => '',
            'adresse' => ''
        ];

        $errors = [];
        $action = '/clients/store';
        $csrf = self::csrfToken();

        require __DIR__ . '/../views/clients/form.php';
    }

    // Enregistrer un nouvel adherent
    public static function store(): void
    {
        if (!self::verifyCsrf()) {
            return;
        }

        $client = self::getFormData();
        $errors = self::validate($client);

        if (!empty($errors)) {
            $titre = 'Ajouter un adhérent';
            $action = '/clients/store';
            $csrf = self::csrfToken();

            require __DIR__ . '/../views/clients/form.php';
            return;
        }

        Client::create($client);

        $_SESSION['flash'] = 'Adhérent ajouté avec succès.';

        \Flight::redirect('/clients', 303);
    }

    // Formulaire de modification
    public static function edit($id): void
    {
        $client = Client::findById((int) $id);

        if ($client === null) {
            \Flight::notFound();
            return;
        }

        $titre = 'Modifier un adhérent';
        $errors = [];
        $action = '/clients/' . $id . '/update';
        $csrf = self::csrfToken();

        require __DIR__ . '/../views/clients/form.php';
    }

    // Enregistrer les modifications
    public static function update($id): void
    {
        if (!self::verifyCsrf()) {
            return;
        }

        $id = (int) $id;

        if (Client::findById($id) === null) {
            \Flight::notFound();
            return;
        }

        $client = self::getFormData();
        $errors = self::validate($client, $id);

        if (!empty($errors)) {
            $titre = 'Modifier un adhérent';
            $action = '/clients/' . $id . '/update';
            $csrf = self::csrfToken();

            require __DIR__ . '/../views/clients/form.php';
            return;
        }

        Client::update($id, $client);

        $_SESSION['flash'] = 'Adhérent modifié avec succès.';

        \Flight::redirect('/clients', 303);
    }

    // Desactiver un adherent
    public static function delete($id): void
    {
        if (!self::verifyCsrf()) {
            return;
        }

        $id = (int) $id;

        if (Client::findById($id) === null) {
            \Flight::notFound();
            return;
        }

        Client::delete($id);

        $_SESSION['flash'] = 'Adhérent supprimé avec succès.';

        \Flight::redirect('/clients', 303);
    }

    // Recuperer les donnees du formulaire
    private static function getFormData(): array
    {
        $data = [];

        foreach (['nom', 'prenom', 'email', 'telephone', 'adresse'] as $field) {
            $value = $_POST[$field] ?? '';

            $data[$field] = is_string($value)
                ? trim($value)
                : '';
        }

        return $data;
    }

    // Validation des donnees
    private static function validate(
        array $data,
        ?int $id = null
    ): array
    {
        $errors = [];

        if (mb_strlen($data['nom']) < 2 ||
            mb_strlen($data['nom']) > 100) {
            $errors['nom'] = 'Le nom doit contenir entre 2 et 100 caractères.';
        }

        if (mb_strlen($data['prenom']) < 2 ||
            mb_strlen($data['prenom']) > 100) {
            $errors['prenom'] = 'Le prénom doit contenir entre 2 et 100 caractères.';
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Adresse e-mail invalide.';
        } elseif (Client::emailExists($data['email'], $id)) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        if ($data['telephone'] !== '' &&
            !preg_match('/^[0-9+().\s-]{6,25}$/', $data['telephone'])) {
            $errors['telephone'] = 'Numéro de téléphone invalide.';
        }

        if (mb_strlen($data['adresse']) > 500) {
            $errors['adresse'] = 'Adresse trop longue.';
        }

        return $errors;
    }

    // Generer un jeton CSRF
    private static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    // Verifier le jeton CSRF
    private static function verifyCsrf(): bool
    {
        $token = $_POST['csrf_token'] ?? '';

        if (!is_string($token) ||
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)) {

            \Flight::halt(403, 'Requête non autorisée.');

            return false;
        }

        return true;
    }
}
