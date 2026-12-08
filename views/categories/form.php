<h1>Modifier la catégorie</h1>
<div class="card">
<?php if ($erreur): ?><p class="err"><?= e($erreur) ?></p><?php endif; ?>
<form method="post" action="/categories/<?= (int)$cat['id'] ?>">
 <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
 <label>Nom <input name="name" value="<?= e($cat['name']) ?>" required></label>
 <label>Description <input name="description" value="<?= e($cat['description'] ?? '') ?>"></label>
 <p><button>Enregistrer</button> <a href="/categories">Annuler</a></p>
</form></div>
