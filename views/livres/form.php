<h1>Modifier le livre</h1>
<div class="card">
<?php if ($erreur): ?><p class="err"><?= e($erreur) ?></p><?php endif; ?>
<form method="post" action="/livres/<?= (int)$l['id'] ?>">
 <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
 <label>Titre <input name="titre" value="<?= e($l['titre'] ?? '') ?>" required></label>
 <label>Auteur <input name="auteur" value="<?= e($l['auteur'] ?? '') ?>" required></label>
 <label>ISBN <input name="isbn" value="<?= e($l['isbn'] ?? '') ?>"></label>
 <label>Exemplaires <input type="number" name="exemplaires" min="0" value="<?= (int)($l['exemplaires'] ?? 1) ?>"></label>
 <p><button>Enregistrer</button> <a href="/livres">Annuler</a></p>
</form></div>
