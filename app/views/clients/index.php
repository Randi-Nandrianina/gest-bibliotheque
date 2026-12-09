
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($titre) ?> - Biblio</title>

    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>

<main class="container">
<div class="user-bar">

    <div>
        Bienvenue,
        <strong>
            <?= htmlspecialchars($_SESSION['user']['nom']) ?>
        </strong>

        (<?= htmlspecialchars($_SESSION['user']['role']) ?>)
    </div>

    <form method="POST" action="/logout">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <button type="submit" class="btn-danger">
            Déconnexion
        </button>

    </form>

</div>
    <h1>Gestion des adhérents</h1>

    <p>Nombre total d'adhérents : <?= $totalClients ?></p>

    <?php if (!empty($message)): ?>
        <div class="alert-success">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div class="toolbar">
        <a href="/clients/create" class="btn">
            + Ajouter un adhérent
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if (empty($clients)): ?>

                <tr>
                    <td colspan="6">Aucun adhérent trouvé.</td>
                </tr>

            <?php else: ?>

                <?php foreach ($clients as $client): ?>

                    <tr>
                        <td><?= (int) $client['id'] ?></td>

                        <td><?= htmlspecialchars($client['nom']) ?></td>

                        <td><?= htmlspecialchars($client['prenom']) ?></td>

                        <td><?= htmlspecialchars($client['email']) ?></td>

                        <td><?= htmlspecialchars($client['telephone'] ?? '') ?></td>

                        <td>
                            <div class="actions">

                                <a class="btn-secondary"
                                   href="/clients/<?= (int) $client['id'] ?>">
                                    Voir
                                </a>

                                <a class="btn-edit"
                                   href="/clients/<?= (int) $client['id'] ?>/edit">
                                    Modifier
                                </a>

                                <form method="POST"
                                      action="/clients/<?= (int) $client['id'] ?>/delete"
                                      onsubmit="return confirm('Supprimer cet adhérent ?');">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= htmlspecialchars($csrf) ?>">

                                    <button type="submit"
                                            class="btn-danger">
                                        Supprimer
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

            </tbody>
        </table>
    </div>

    <div class="pagination">

        <?php if ($page > 1): ?>
            <a href="/clients?page=<?= $page - 1 ?>">
                Précédent
            </a>
        <?php endif; ?>

        <span>Page <?= $page ?> sur <?= $totalPages ?></span>

        <?php if ($page < $totalPages): ?>
            <a href="/clients?page=<?= $page + 1 ?>">
                Suivant
            </a>
        <?php endif; ?>

    </div>

    <a href="/">Retour à l'accueil</a>

</main>

</body>
</html>
