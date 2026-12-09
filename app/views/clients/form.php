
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

    <h1><?= htmlspecialchars($titre) ?></h1>

    <?php if (!empty($errors)): ?>
        <div class="alert-error">
            <strong>Veuillez corriger les erreurs suivantes :</strong>

            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST"
          action="<?= htmlspecialchars($action) ?>"
          class="client-form">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars($csrf) ?>">

        <div class="form-group">
            <label for="nom">Nom *</label>

            <input type="text"
                   id="nom"
                   name="nom"
                   required
                   maxlength="100"
                   value="<?= htmlspecialchars($client['nom'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="prenom">Prénom *</label>

            <input type="text"
                   id="prenom"
                   name="prenom"
                   required
                   maxlength="100"
                   value="<?= htmlspecialchars($client['prenom'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="email">Adresse e-mail *</label>

            <input type="email"
                   id="email"
                   name="email"
                   required
                   value="<?= htmlspecialchars($client['email'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="telephone">Téléphone</label>

            <input type="tel"
                   id="telephone"
                   name="telephone"
                   value="<?= htmlspecialchars($client['telephone'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="adresse">Adresse</label>

            <textarea id="adresse"
                      name="adresse"
                      rows="4"
                      maxlength="500"><?= htmlspecialchars($client['adresse'] ?? '') ?></textarea>
        </div>

        <div class="actions">
            <button type="submit" class="btn">
                Enregistrer
            </button>

            <a href="/clients" class="btn-secondary">
                Annuler
            </a>
        </div>

    </form>

</main>

</body>
</html>
