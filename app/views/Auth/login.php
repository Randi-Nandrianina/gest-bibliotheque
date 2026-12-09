
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Connexion - Biblio</title>

    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="auth-page">

    <main class="auth-card">

        <div class="auth-logo">BIBLIO</div>

        <h1>Connexion</h1>

        <p>Connectez-vous à votre espace personnel.</p>

        <?php if (!empty($error)): ?>
            <div class="alert-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/login">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars($csrf) ?>">

            <div class="form-group">

                <label for="email">Adresse e-mail</label>

                <input type="email"
                       id="email"
                       name="email"
                       autocomplete="username"
                       placeholder="exemple@email.com"
                       value="<?= htmlspecialchars($email) ?>"
                       required>

            </div>

            <div class="form-group">

                <label for="password">Mot de passe</label>

                <input type="password"
                       id="password"
                       name="password"
                       autocomplete="current-password"
                       placeholder="Votre mot de passe"
                       required>

            </div>

            <button type="submit" class="btn auth-submit">
                Se connecter
            </button>

        </form>

        <div class="auth-footer">
            <a href="/">Retour à l'accueil</a>
        </div>

    </main>

</body>
</html>
