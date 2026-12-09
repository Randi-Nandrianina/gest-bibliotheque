
<?php

require_once __DIR__ . '/../models/Utilisateur.php';

class AuthMiddleware
{
    // Verifier si l'utilisateur est connecte
    public static function check(): bool
    {
        if (empty($_SESSION['user']['id'])) {
            \Flight::redirect('/login');
            return false;
        }

        // Verifier que le compte est toujours actif
        $user = Utilisateur::findById(
            (int) $_SESSION['user']['id']
        );

        if ($user === null) {
            unset($_SESSION['user']);

            \Flight::redirect('/login');
            return false;
        }

        // Actualiser le role depuis la base
        $_SESSION['user']['role'] = $user['role'];
        $_SESSION['user']['nom'] = $user['nom'];

        return true;
    }

    // Verifier les permissions
    public static function role(array $roles): bool
    {
        if (!self::check()) {
            return false;
        }

        $role = $_SESSION['user']['role'];

        if (!in_array($role, $roles, true)) {
            \Flight::halt(
                403,
                'Accès refusé : permissions insuffisantes.'
            );

            return false;
        }

        return true;
    }
public static function checkPublic(): bool
{
    return !empty($_SESSION['user']['id']);
}
}
