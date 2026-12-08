
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Biblio - Détail adhérent</title>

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

        <h1>Détail de l'adhérent</h1>

        <div class="detail-card">

            <h2>
                <?= htmlspecialchars($client['prenom'], ENT_QUOTES, 'UTF-8') ?>
                <?= htmlspecialchars($client['nom'], ENT_QUOTES, 'UTF-8') ?>
            </h2>

            <p>
                <strong>Identifiant :</strong>
                <?= (int) $client['id'] ?>
            </p>

            <p>
                <strong>Email :</strong>
                <?= htmlspecialchars($client['email'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Téléphone :</strong>
                <?= htmlspecialchars($client['telephone'] ?? 'Non renseigné', ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Adresse :</strong>
                <?= htmlspecialchars($client['adresse'] ?? 'Non renseignée', ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Date d'inscription :</strong>
                <?= htmlspecialchars($client['date_inscription'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Statut :</strong>

                <span class="status">Actif</span>
            </p>

            <a href="/clients" class="btn">
                Retour à la liste
            </a>

        </div>

    </main>

</body>

</html>
