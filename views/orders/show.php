<h1>Commande n° <?= (int)$o['id'] ?> <span class="badge st-<?= e($o['status']) ?>"><?= e(status_label($o['status'])) ?></span></h1>
<div class="card">
 <p>Client : <a href="/clients/<?= (int)$o['client_id'] ?>"><?= e($o['client_prenom'] . ' ' . $o['client_nom']) ?></a><br>
 Créée par <?= e($o['user_login']) ?> le <?= e($o['created_at']) ?></p>
 <?php
  $labels = ['validated' => 'Valider la commande', 'delivered' => 'Marquer comme livrée', 'cancelled' => 'Annuler la commande'];
  foreach ($transitions as $t): ?>
  <form method="post" action="/commandes/<?= (int)$o['id'] ?>/statut" style="display:inline"
        <?= $t === 'cancelled' ? 'onsubmit="return confirm(\'Annuler cette commande ?\')"' : '' ?>>
   <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="to" value="<?= e($t) ?>">
   <button class="<?= $t === 'cancelled' ? 'danger' : '' ?>"><?= e($labels[$t] ?? $t) ?></button>
  </form>
 <?php endforeach; ?>
 <a href="/commandes">Retour à la liste</a>
</div>

<div class="card" style="overflow-x:auto"><table>
 <tr><th>Produit</th><th>Prix unitaire</th><th>Quantité</th><th>Sous-total</th><?php if ($editable): ?><th></th><?php endif; ?></tr>
 <?php foreach ($lines as $l): ?>
 <tr><td><?= e($l['name']) ?></td><td><?= e(money($l['unit_price'])) ?></td>
  <td>
   <?php if ($editable): ?>
   <form method="post" action="/commandes/<?= (int)$o['id'] ?>/lignes/<?= (int)$l['id'] ?>" style="display:inline">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="number" name="quantity" min="1" value="<?= (int)$l['quantity'] ?>" style="width:70px"> <button>OK</button>
   </form>
   <?php else: ?><?= (int)$l['quantity'] ?><?php endif; ?>
  </td>
  <td><?= e(money($l['quantity'] * $l['unit_price'])) ?></td>
  <?php if ($editable): ?>
  <td><form method="post" action="/commandes/<?= (int)$o['id'] ?>/lignes/<?= (int)$l['id'] ?>/delete" style="display:inline" onsubmit="return confirm('Retirer cette ligne ?')">
   <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><button class="danger">Retirer</button></form></td>
  <?php endif; ?>
 </tr>
 <?php endforeach; ?>
 <?php if (!$lines): ?><tr><td colspan="5" class="muted">Aucune ligne.</td></tr><?php endif; ?>
 <tr><th colspan="3">Total</th><th><?= e(money($o['total'])) ?></th><?php if ($editable): ?><th></th><?php endif; ?></tr>
</table></div>

<?php if ($editable): ?>
<div class="card"><h3>Ajouter une ligne</h3>
<form method="post" action="/commandes/<?= (int)$o['id'] ?>/lignes">
 <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
 <select name="product_id" required><option value="">Produit…</option>
  <?php foreach ($products as $p): ?>
  <option value="<?= (int)$p['id'] ?>"><?= e($p['name'] . ' – ' . money($p['price']) . ' (stock ' . (int)$p['stock'] . ')') ?></option>
  <?php endforeach; ?>
 </select>
 <input type="number" name="quantity" min="1" value="1" style="width:80px"> <button>Ajouter</button>
</form></div>
<?php endif; ?>
