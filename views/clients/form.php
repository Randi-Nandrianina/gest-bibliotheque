<h1><?= $c['id'] ? 'Modifier' : 'Nouveau' ?> client</h1>
<div class="card">
<?php if ($erreur): ?><p class="err"><?= e($erreur) ?></p><?php endif; ?>
<form method="post" action="/clients<?= $c['id'] ? '/' . (int)$c['id'] : '' ?>">
 <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
 <label>Nom <input name="nom" value="<?= e($c['nom'] ?? '') ?>" required></label>
 <label>Prénom <input name="prenom" value="<?= e($c['prenom'] ?? '') ?>" required></label>
 <label>Email <input type="email" name="email" value="<?= e($c['email'] ?? '') ?>"></label>
 <label>Téléphone <input name="telephone" value="<?= e($c['telephone'] ?? '') ?>"></label>
 <p><button>Enregistrer</button> <a href="/clients">Annuler</a></p>
</form></div>
