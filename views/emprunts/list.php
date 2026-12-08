<h1>Emprunts</h1>
<p>
 <a href="/emprunts"><?= $statut === '' ? '<strong>Tous</strong>' : 'Tous' ?></a> |
 <a href="/emprunts?statut=cours"><?= $statut === 'cours' ? '<strong>En cours</strong>' : 'En cours' ?></a> |
 <a href="/emprunts?statut=retard"><?= $statut === 'retard' ? '<strong>En retard</strong>' : 'En retard' ?></a> |
 <a href="/emprunts?statut=rendu"><?= $statut === 'rendu' ? '<strong>Rendus</strong>' : 'Rendus' ?></a>
</p>
<div class="card"><h3>Nouvel emprunt (14 jours)</h3>
<form method="post" action="/emprunts">
 <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
 <select name="client_id" required><option value="">Client…</option>
  <?php foreach ($clients as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['nom'].' '.$c['prenom']) ?></option><?php endforeach; ?>
 </select>
 <select name="livre_id" required><option value="">Livre disponible…</option>
  <?php foreach ($livres as $l): ?><option value="<?= (int)$l['id'] ?>"><?= e($l['titre']) ?></option><?php endforeach; ?>
 </select>
 <button>Emprunter</button>
</form></div>
<div class="card"><table>
 <tr><th>Client</th><th>Livre</th><th>Emprunté le</th><th>À rendre le</th><th>Statut</th></tr>
 <?php foreach ($emprunts as $m):
   $retard = !$m['date_retour'] && $m['date_retour_prevue'] < date('Y-m-d'); ?>
 <tr><td><?= e($m['nom'].' '.$m['prenom']) ?></td><td><?= e($m['titre']) ?></td>
  <td><?= e($m['date_emprunt']) ?></td><td><?= e($m['date_retour_prevue']) ?></td>
  <td>
   <?php if ($m['date_retour']): ?>Rendu le <?= e($m['date_retour']) ?>
   <?php else: ?>
    <?= $retard ? '<span class="err">En retard</span>' : 'En cours' ?>
    <form method="post" action="/emprunts/<?= (int)$m['id'] ?>/retour" style="display:inline">
     <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><button>Retour</button>
    </form>
   <?php endif; ?>
  </td></tr>
 <?php endforeach; ?>
</table></div>
