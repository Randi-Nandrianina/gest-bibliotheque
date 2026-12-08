<h1>Nouvelle commande</h1>
<div class="card">
<?php if ($erreur): ?><p class="err"><?= e($erreur) ?></p><?php endif; ?>
<form method="post" action="/commandes">
 <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
 <label>Client
  <select name="client_id" required><option value="">Choisir…</option>
   <?php foreach ($clients as $c): ?>
   <option value="<?= (int)$c['id'] ?>" <?= (int)($old['client_id'] ?? 0) === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nom'] . ' ' . $c['prenom']) ?></option>
   <?php endforeach; ?>
  </select></label>
 <h3>Lignes</h3>
 <table id="lines">
  <tr><th>Produit</th><th>Quantité</th><th></th></tr>
  <tr class="line">
   <td><select name="product_id[]" required><option value="">Choisir…</option>
    <?php foreach ($products as $p): ?>
    <option value="<?= (int)$p['id'] ?>"><?= e($p['name'] . ' – ' . money($p['price']) . ' (stock ' . (int)$p['stock'] . ')') ?></option>
    <?php endforeach; ?>
   </select></td>
   <td><input type="number" name="quantity[]" min="1" value="1" required style="width:80px"></td>
   <td><button type="button" class="danger rm">×</button></td>
  </tr>
 </table>
 <p><button type="button" id="add">+ Ajouter une ligne</button></p>
 <p><button>Créer la commande (brouillon)</button> <a href="/commandes">Annuler</a></p>
</form></div>
<script>
(function () {
  var table = document.getElementById('lines');
  document.getElementById('add').addEventListener('click', function () {
    var row = table.querySelector('.line').cloneNode(true);
    row.querySelector('select').value = '';
    row.querySelector('input').value = 1;
    table.appendChild(row);
  });
  table.addEventListener('click', function (ev) {
    if (!ev.target.classList.contains('rm')) return;
    if (table.querySelectorAll('.line').length > 1) ev.target.closest('.line').remove();
  });
})();
</script>
