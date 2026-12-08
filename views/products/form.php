<h1><?= $p['id'] ? 'Modifier' : 'Nouveau' ?> produit</h1>
<div class="card">
<?php if ($erreur): ?><p class="err"><?= e($erreur) ?></p><?php endif; ?>
<form method="post" action="/produits<?= $p['id'] ? '/' . (int)$p['id'] : '' ?>">
 <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
 <label>Nom <input name="name" value="<?= e($p['name'] ?? '') ?>" required></label>
 <label>Description <input name="description" value="<?= e($p['description'] ?? '') ?>"></label>
 <label>Prix (<?= e(CURRENCY) ?>) <input type="number" name="price" min="0" step="1" value="<?= e($p['price'] ?? 0) ?>" required></label>
 <label>Stock <input type="number" name="stock" min="0" step="1" value="<?= e($p['stock'] ?? 0) ?>" required></label>
 <label>Catégorie
  <select name="category_id" required><option value="">Choisir…</option>
   <?php foreach ($cats as $c): ?>
   <option value="<?= (int)$c['id'] ?>" <?= (int)($p['category_id'] ?? 0) === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
   <?php endforeach; ?>
  </select></label>
 <p><button>Enregistrer</button> <a href="/produits">Annuler</a></p>
</form></div>
