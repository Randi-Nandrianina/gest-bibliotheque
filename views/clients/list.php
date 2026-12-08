<h1>Clients</h1>
<form method="get" action="/clients" style="margin-bottom:1rem">
 <input name="q" value="<?= e($q) ?>" placeholder="Rechercher…"> <button>Chercher</button>
 <a class="btn" href="/clients/new">+ Nouveau client</a>
</form>
<div class="card"><table>
 <tr><th>Nom</th><th>Prénom</th><th>Email</th><th>Téléphone</th><th></th></tr>
 <?php foreach ($clients as $c): ?>
 <tr><td><a href="/clients/<?= (int)$c['id'] ?>"><?= e($c['nom']) ?></a></td><td><?= e($c['prenom']) ?></td><td><?= e($c['email']) ?></td><td><?= e($c['telephone']) ?></td>
  <td>
   <a href="/clients/<?= (int)$c['id'] ?>/edit">Modifier</a>
   <?php if (user()['role'] === 'admin'): ?>
   <form method="post" action="/clients/<?= (int)$c['id'] ?>/delete" style="display:inline" onsubmit="return confirm('Supprimer ce client ?')">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><button class="danger">Supprimer</button>
   </form>
   <?php endif; ?>
  </td></tr>
 <?php endforeach; ?>
</table></div>
