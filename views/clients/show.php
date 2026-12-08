<h1><?= e($c['prenom'] . ' ' . $c['nom']) ?></h1>
<div class="card">
 <p>Email : <?= e($c['email'] ?: '—') ?><br>Téléphone : <?= e($c['telephone'] ?: '—') ?><br>
 Inscrit le : <?= e($c['created_at']) ?></p>
 <a class="btn" href="/clients/<?= (int)$c['id'] ?>/edit">Modifier</a> <a href="/clients">Retour</a>
</div>
<h3>Historique des emprunts</h3>
<div class="card"><table>
 <tr><th>Livre</th><th>Emprunté le</th><th>À rendre le</th><th>Statut</th></tr>
 <?php foreach ($emprunts as $m): $retard = !$m['date_retour'] && $m['date_retour_prevue'] < date('Y-m-d'); ?>
 <tr><td><?= e($m['titre']) ?></td><td><?= e($m['date_emprunt']) ?></td><td><?= e($m['date_retour_prevue']) ?></td>
  <td><?= $m['date_retour'] ? 'Rendu le ' . e($m['date_retour']) : ($retard ? '<span class="err">En retard</span>' : 'En cours') ?></td></tr>
 <?php endforeach; ?>
 <?php if (!$emprunts): ?><tr><td colspan="4">Aucun emprunt.</td></tr><?php endif; ?>
</table></div>
