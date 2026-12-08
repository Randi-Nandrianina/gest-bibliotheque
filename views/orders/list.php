<h1>Commandes</h1>
<form method="get" action="/commandes" class="filters" data-live>
 <input type="search" name="q" value="<?= e($q) ?>" placeholder="Client ou n° de commande…">
 <select name="statut"><option value="">Tous les statuts</option>
  <?php foreach (ORDER_STATUSES as $k => $label): ?>
  <option value="<?= e($k) ?>" <?= $statut === $k ? 'selected' : '' ?>><?= e($label) ?></option>
  <?php endforeach; ?>
 </select>
 <label style="margin:0">Du <input type="date" name="from" value="<?= e($from) ?>"></label>
 <label style="margin:0">au <input type="date" name="to" value="<?= e($to) ?>"></label>
 <input type="hidden" name="sort" value="<?= e($sort) ?>"><input type="hidden" name="dir" value="<?= e($dir) ?>">
 <noscript><button>Filtrer</button></noscript>
 <?php if ($filtered): ?><a href="/commandes">Réinitialiser</a><?php endif; ?>
 <a class="btn" href="/commandes/new">+ Nouvelle commande</a>
</form>
<p class="muted"><?= (int)$p['total'] ?> résultat(s)<?= is_admin() ? '' : ' (vos commandes)' ?></p>
<div class="card" style="overflow-x:auto"><table>
 <tr>
  <th><?= sort_link('N°', 'id', $sort, $dir) ?></th>
  <th><?= sort_link('Client', 'client', $sort, $dir) ?></th>
  <th><?= sort_link('Statut', 'status', $sort, $dir) ?></th>
  <th><?= sort_link('Total', 'total', $sort, $dir) ?></th>
  <th><?= sort_link('Date', 'date', $sort, $dir) ?></th>
  <th>Créée par</th>
 </tr>
 <?php foreach ($rows as $o): ?>
 <tr><td><a href="/commandes/<?= (int)$o['id'] ?>">#<?= (int)$o['id'] ?></a></td>
  <td><?= e($o['client_prenom'] . ' ' . $o['client_nom']) ?></td>
  <td><span class="badge st-<?= e($o['status']) ?>"><?= e(status_label($o['status'])) ?></span></td>
  <td><?= e(money($o['total'])) ?></td><td><?= e($o['created_at']) ?></td><td><?= e($o['user_login']) ?></td></tr>
 <?php endforeach; ?>
 <?php if (!$rows): ?>
 <tr><td colspan="6" class="muted">
  <?= $filtered ? 'Aucune commande ne correspond à ces critères. <a href="/commandes">Réinitialiser les filtres</a>' : 'Aucune commande pour le moment.' ?>
 </td></tr>
 <?php endif; ?>
</table></div>
<?= pager($p) ?>
