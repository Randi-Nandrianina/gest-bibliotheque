
<?php

require_once __DIR__ . '/../app/config/database.php';

if (PHP_SAPI !== 'cli') {
    exit('Ce script doit être exécuté dans le terminal.');
}

$pdo = getDatabase();

$users = [
    [
        'nom' => 'Administrateur',
        'email' => 'admin@biblio.test',
        'password' => 'AdminBiblio2026!',
        'role' => 'administrateur'
    ],
    [
        'nom' => 'Gestionnaire',
        'email' => 'gestionnaire@biblio.test',
        'password' => 'GestionBiblio2026!',
        'role' => 'gestionnaire'
    ],
    [
        'nom' => 'Utilisateur',
        'email' => 'utilisateur@biblio.test',
        'password' => 'UserBiblio2026!',
        'role' => 'utilisateur'
    ]
];

foreach ($users as $user) {

    $stmt = $pdo->prepare(
        "SELECT id FROM roles WHERE nom = :nom"
    );

    $stmt->execute([
        'nom' => $user['role']
    ]);

    $roleId = $stmt->fetchColumn();

    if ($roleId === false) {
        echo "Role introuvable : " . $user['role'] . PHP_EOL;
        continue;
    }

    $stmt = $pdo->prepare(
        "SELECT id FROM utilisateurs WHERE email = :email"
    );

    $stmt->execute([
        'email' => $user['email']
    ]);

    if ($stmt->fetchColumn() !== false) {
        echo "Compte deja existant : " . $user['email'] . PHP_EOL;
        continue;
    }

    $sql = "INSERT INTO utilisateurs
            (nom, email, password_hash, role_id)
            VALUES
            (:nom, :email, :password_hash, :role_id)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'nom' => $user['nom'],
        'email' => $user['email'],
        'password_hash' => password_hash(
            $user['password'],
            PASSWORD_DEFAULT
        ),
        'role_id' => $roleId
    ]);

    echo "Compte cree : " . $user['email'] . PHP_EOL;
}

echo "Initialisation terminee." . PHP_EOL;
