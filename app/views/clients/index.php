
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Biblio - Adhérents</title>

    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>

    <header class="navbar">
        <a href="/" class="logo">BIBLIO</a>

        <nav>
            <a href="/">Accueil</a>
            <a href="/clients">Adhérents</a>
        </nav>
    </header>

    <main class="container">

        <div class="page-header">
            <div>
                <h1>Gestion des adhérents</h1>

                <p class="subtitle">
                    Consultez les adhérents de la bibliothèque.
                </p>
            </div>
        </div>

        <div class="stat-card">
            <p>Total des adhérents actifs</p>

            <strong><?= $totalClients ?></strong>
        </div>

        <div class="table-container">

            <?php if (empty($clients)): ?>

                <div class="empty-state">
                    Aucun adhérent enregistré.
                </div>

            <?php else: ?>

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($clients as $client): ?>

                            <tr>
                                <td>
                                    <?= (int) $client['id'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($client['nom'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($client['prenom'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($client['email'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($client['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <span class="status">
                                        Actif
                                    </span>
                                </td>

                                <td>
                                    <a class="btn"
                                       href="/clients/<?= (int) $client['id'] ?>">
                                        Voir
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            <?php endif; ?>

        </div>

        <?php if ($totalPages > 1): ?>

            <div class="pagination">

                <?php if ($page > 1): ?>

                    <a href="/clients?page=<?= $page - 1 ?>">
                        Précédent
                    </a>

                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <a href="/clients?page=<?= $i ?>"
                       class="<?= $i === $page ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>

                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>

                    <a href="/clients?page=<?= $page + 1 ?>">
                        Suivant
                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </main>

    <footer>
        Biblio - Application de gestion de bibliothèque
    </footer>

</body>

</html>
