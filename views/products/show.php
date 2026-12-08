<h1><?= e($p['name']) ?></h1>
<div class="card">
 <p>Catégorie : <a href="/produits?cat=<?= (int)$p['category_id'] ?>"><?= e($p['category']) ?></a><br>
 Prix : <strong><?= e(money($p['price'])) ?></strong><br>
 Stock : <?= (int)$p['stock'] === 0 ? '<span class="err">Rupture</span>' : (int)$p['stock'] ?><br>
 Ajouté le : <?= e($p['created_at']) ?></p>
 <?php if ($p['description']): ?><p><?= e($p['description']) ?></p><?php endif; ?>
 <?php if (is_admin()): ?><a class="btn" href="/produits/<?= (int)$p['id'] ?>/edit">Modifier</a><?php endif; ?>
 <a href="/produits">Retour à la liste</a>
</div>
