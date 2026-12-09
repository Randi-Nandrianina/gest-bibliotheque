
<?php

require_once __DIR__ . '/../config/database.php';

class Utilisateur
{
    // Rechercher un utilisateur par son email
    public static function findByEmail(string $email): ?array
    {
        $pdo = getDatabase();

        $sql = "SELECT u.*, r.nom AS role
                FROM utilisateurs u
                INNER JOIN roles r ON u.role_id = r.id
                WHERE u.email = :email
                AND u.actif = 1";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'email' => $email
        ]);

        $utilisateur = $stmt->fetch();

        return $utilisateur === false
            ? null
            : $utilisateur;
    }

    // Rechercher un utilisateur par son identifiant
    public static function findById(int $id): ?array
    {
        $pdo = getDatabase();

        $sql = "SELECT u.*, r.nom AS role
                FROM utilisateurs u
                INNER JOIN roles r ON u.role_id = r.id
                WHERE u.id = :id
                AND u.actif = 1";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        $utilisateur = $stmt->fetch();

        return $utilisateur === false
            ? null
            : $utilisateur;
    }

    // Verifier les identifiants de connexion
    public static function authenticate(
        string $email,
        string $password
    ): ?array
    {
        $utilisateur = self::findByEmail($email);

        if ($utilisateur === null) {
            return null;
        }

        if (!password_verify(
            $password,
            $utilisateur['password_hash']
        )) {
            return null;
        }

        unset($utilisateur['password_hash']);

        return $utilisateur;
    }
}
