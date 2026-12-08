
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

        $stmt->bindValue(
            ':limit',
            $limit,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':offset',
            $offset,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Compter les adherents actifs
    public static function count(): int
    {
        $pdo = getDatabase();

        $sql = "SELECT COUNT(*)
                FROM clients
                WHERE actif = 1";

        return (int) $pdo->query($sql)->fetchColumn();
    }

    // Rechercher un adherent par son identifiant
    public static function findById(int $id): ?array
    {
        $pdo = getDatabase();

        $sql = "SELECT * FROM clients
                WHERE id = :id
                AND actif = 1";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        $client = $stmt->fetch();

        return $client === false ? null : $client;
    }
}
