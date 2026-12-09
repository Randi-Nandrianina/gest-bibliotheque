
<?php

require_once __DIR__ . '/../config/database.php';

class Client
{
    // Recuperer les adherents actifs avec pagination
    public static function getAll(
        int $limit = 5,
        int $offset = 0
    ): array
    {
        $pdo = getDatabase();

        $sql = "SELECT * FROM clients
                WHERE actif = 1
                ORDER BY id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Compter les adherents actifs
    public static function count(): int
    {
        $pdo = getDatabase();

        return (int) $pdo->query(
            "SELECT COUNT(*) FROM clients WHERE actif = 1"
        )->fetchColumn();
    }

    // Rechercher un adherent
    public static function findById(int $id): ?array
    {
        $pdo = getDatabase();

        $stmt = $pdo->prepare(
            "SELECT * FROM clients
             WHERE id = :id AND actif = 1"
        );

        $stmt->execute(['id' => $id]);

        $client = $stmt->fetch();

        return $client === false ? null : $client;
    }

    // Ajouter un adherent
    public static function create(array $data): int
    {
        $pdo = getDatabase();

        $sql = "INSERT INTO clients
                (nom, prenom, email, telephone, adresse)
                VALUES
                (:nom, :prenom, :email, :telephone, :adresse)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'telephone' => $data['telephone'],
            'adresse' => $data['adresse']
        ]);

        return (int) $pdo->lastInsertId();
    }

    // Modifier un adherent
    public static function update(int $id, array $data): bool
    {
        $pdo = getDatabase();

        $sql = "UPDATE clients SET
                    nom = :nom,
                    prenom = :prenom,
                    email = :email,
                    telephone = :telephone,
                    adresse = :adresse
                WHERE id = :id AND actif = 1";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'telephone' => $data['telephone'],
            'adresse' => $data['adresse']
        ]);
    }

    // Suppression logique d'un adherent
    public static function delete(int $id): bool
    {
        $pdo = getDatabase();

        $stmt = $pdo->prepare(
            "UPDATE clients
             SET actif = 0
             WHERE id = :id AND actif = 1"
        );

        return $stmt->execute(['id' => $id]);
    }

    // Verifier si une adresse email existe deja
    public static function emailExists(
        string $email,
        ?int $exceptId = null
    ): bool
    {
        $pdo = getDatabase();

        $sql = "SELECT COUNT(*) FROM clients
                WHERE email = :email COLLATE NOCASE";

        $params = ['email' => $email];

        if ($exceptId !== null) {
            $sql .= " AND id != :id";
            $params['id'] = $exceptId;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }
}
