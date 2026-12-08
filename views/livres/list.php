<h1>Livres</h1>
<?php if ($erreur): ?><p class="err"><?= e($erreur) ?></p><?php endif; ?>
<div class="card"><h3>Ajouter un livre</h3>
<form method="post" action="/livres">
 <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
 <input name="titre" placeholder="Titre" required> <input name="auteur" placeholder="Auteur" required>
 <input name="isbn" placeholder="ISBN"> <input type="number" name="exemplaires" value="1" min="0" style="width:70px">
 <button>Ajouter</button>
</form></div>
<form method="get" action="/livres" style="margin-bottom:1rem">
 <input name="q" value="<?= e($q) ?>" placeholder="Rechercher titre, auteur, ISBN…"> <button>Chercher</button>
</form>
<div class="card"><table>
 <tr><th>Titre</th><th>Auteur</th><th>ISBN</th><th>Disponibles</th><th></th></tr>
 <?php foreach ($livres as $l): ?>
 <tr><td><?= e($l['titre']) ?></td><td><?= e($l['auteur']) ?></td><td><?= e($l['isbn']) ?></td>
  <td><?= (int)$l['disponibles'] ?> / <?= (int)$l['exemplaires'] ?></td>
  <td>
   <a href="/livres/<?= (int)$l['id'] ?>/edit">Modifier</a>
   <?php if (user()['role'] === 'admin'): ?>
   <form method="post" action="/livres/<?= (int)$l['id'] ?>/delete" style="display:inline" onsubmit="return confirm('Supprimer ce livre ?')">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><button class="danger">Supprimer</button>
   </form>
   <?php endif; ?>
  </td></tr>
 <?php endforeach; ?>
</table></div>
