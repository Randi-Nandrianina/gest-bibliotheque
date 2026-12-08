<h1>Tableau de bord</h1>
<div class="stats">
 <div class="card"><?= e($stats['clients']) ?><br><small>clients</small></div>
 <div class="card"><?= e($stats['livres']) ?><br><small>livres</small></div>
 <div class="card"><?= e($stats['emprunts']) ?><br><small>emprunts en cours</small></div>
 <div class="card <?= $stats['retards'] ? 'err' : '' ?>"><?= e($stats['retards']) ?><br><small>en retard</small></div>
</div>
