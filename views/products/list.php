<h1>Produits</h1>
<form method="get" action="/produits" class="filters" data-live>
 <input type="search" name="q" value="<?= e($q) ?>" placeholder="Rechercher un produit…">
 <select name="cat"><option value="">Toutes les catégories</option>
  <?php foreach ($cats as $c): ?>
  <option value="<?= (int)$c['id'] ?>" <?= $cat === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
  <?php endforeach; ?>
 </select>
 <select name="stock">
  <option value="">Tout le stock</option>
  <option value="ok" <?= $stock === 'ok' ? 'selected' : '' ?>>En stock</option>
  <option value="out" <?= $stock === 'out' ? 'selected' : '' ?>>En rupture</option>
 </select>
 <input type="hidden" name="sort" value="<?= e($sort) ?>"><input type="hidden" name="dir" value="<?= e($dir) ?>">
 <noscript><button>Filtrer</button></noscript>
 <?php if ($filtered): ?><a href="/produits">Réinitialiser</a><?php endif; ?>
 <?php if (is_admin()): ?><a class="btn" href="/produits/new">+ Nouveau produit</a><?php endif; ?>
</form>
<p class="muted"><?= (int)$p['total'] ?> résultat(s)</p>
<div class="card" style="overflow-x:auto"><table>
 <tr>
  <th><?= sort_link('Nom', 'name', $sort, $dir) ?></th>
  <th><?= sort_link('Catégorie', 'category', $sort, $dir) ?></th>
  <th><?= sort_link('Prix', 'price', $sort, $dir) ?></th>
  <th><?= sort_link('Stock', 'stock', $sort, $dir) ?></th>
  <th></th>
 </tr>
 <?php foreach ($rows as $r): ?>
 <tr><td><a href="/produits/<?= (int)$r['id'] ?>"><?= e($r['name']) ?></a></td>
  <td><?= e($r['category']) ?></td><td><?= e(money($r['price'])) ?></td>
  <td><?= (int)$r['stock'] === 0 ? '<span class="err">Rupture</span>' : (int)$r['stock'] ?></td>
  <td><?php if (is_admin()): ?><a href="/produits/<?= (int)$r['id'] ?>/edit">Modifier</a><?php endif; ?></td></tr>
 <?php endforeach; ?>
 <?php if (!$rows): ?>
 <tr><td colspan="5" class="muted">
  <?= $filtered ? 'Aucun produit ne correspond à ces critères. <a href="/produits">Réinitialiser les filtres</a>' : 'Aucun produit pour le moment.' ?>
 </td></tr>
 <?php endif; ?>
</table></div>
<?= pager($p) ?>
