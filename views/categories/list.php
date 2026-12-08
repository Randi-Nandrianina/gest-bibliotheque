<h1>Catégories</h1>
<?php if ($erreur): ?><p class="err"><?= e($erreur) ?></p><?php endif; ?>
<?php if (is_admin()): ?>
<div class="card"><h3>Ajouter une catégorie</h3>
<form method="post" action="/categories">
 <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
 <input name="name" placeholder="Nom" required> <input name="description" placeholder="Description">
 <button>Ajouter</button>
</form></div>
<?php endif; ?>
<div class="card"><table>
 <tr><th>Nom</th><th>Description</th><th>Produits</th><th></th></tr>
 <?php foreach ($cats as $c): ?>
 <tr><td><a href="/produits?cat=<?= (int)$c['id'] ?>"><?= e($c['name']) ?></a></td><td><?= e($c['description']) ?></td><td><?= (int)$c['nb'] ?></td>
  <td>
   <?php if (is_admin()): ?>
   <a href="/categories/<?= (int)$c['id'] ?>/edit">Modifier</a>
   <form method="post" action="/categories/<?= (int)$c['id'] ?>/delete" style="display:inline" onsubmit="return confirm('Supprimer cette catégorie ?')">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><button class="danger">Supprimer</button>
   </form>
   <?php endif; ?>
  </td></tr>
 <?php endforeach; ?>
 <?php if (!$cats): ?><tr><td colspan="4" class="muted">Aucune catégorie.</td></tr><?php endif; ?>
</table></div>
