
<?php

require_once __DIR__ . '/../models/Utilisateur.php';

class AuthController
{
    // Afficher le formulaire de connexion
    public static function login(): void
    {
        if (isset($_SESSION['user'])) {
            \Flight::redirect('/clients');
            return;
        }

        $titre = 'Connexion';
        $error = null;
        $email = '';
        $csrf = self::csrfToken();

        require __DIR__ . '/../views/auth/login.php';
    }

    // Traiter la connexion
    public static function authenticate(): void
    {
        if (!self::verifyCsrf()) {
            return;
        }

        $email = is_string($_POST['email'] ?? null)
            ? trim($_POST['email'])
            : '';

        $password = is_string($_POST['password'] ?? null)
            ? $_POST['password']
            : '';

        $titre = 'Connexion';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)
            || $password === '') {

            $error = 'Veuillez renseigner vos identifiants.';
            $csrf = self::csrfToken();

            require __DIR__ . '/../views/auth/login.php';
            return;
        }

        $utilisateur = Utilisateur::authenticate(
            $email,
            $password
        );

        if ($utilisateur === null) {
            $error = 'Email ou mot de passe incorrect.';
            $csrf = self::csrfToken();

            require __DIR__ . '/../views/auth/login.php';
            return;
        }

        // Protection contre la fixation de session
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $utilisateur['id'],
            'nom' => $utilisateur['nom'],
            'email' => $utilisateur['email'],
            'role' => $utilisateur['role']
        ];

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        $_SESSION['flash'] = 'Connexion réussie.';

        if (in_array(
            $utilisateur['role'],
            ['administrateur', 'gestionnaire'],
            true
        )) {
            \Flight::redirect('/clients', 303);
        } else {
            \Flight::redirect('/', 303);
        }
    }

    // Deconnexion
    public static function logout(): void
    {
        if (!self::verifyCsrf()) {
            return;
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        \Flight::redirect('/login', 303);
    }

    // Generation du jeton CSRF
    private static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    // Verification du jeton CSRF
    private static function verifyCsrf(): bool
    {
        $token = $_POST['csrf_token'] ?? '';

        if (!is_string($token)
            || empty($_SESSION['csrf_token'])
            || !hash_equals($_SESSION['csrf_token'], $token)) {

            \Flight::halt(403, 'Requête non autorisée.');
            return false;
        }

        return true;
    }
}
