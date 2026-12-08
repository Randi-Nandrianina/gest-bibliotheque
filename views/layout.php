<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> – Bibliothèque</title>
<style>
 :root{--bg:#f6f5f1;--fg:#222;--card:#fff;--accent:#2f5d50;--line:#ddd}
 @media(prefers-color-scheme:dark){:root{--bg:#1c1d1c;--fg:#eee;--card:#262826;--accent:#6fb59f;--line:#444}}
 body{font-family:system-ui,sans-serif;background:var(--bg);color:var(--fg);margin:0}
 nav{background:var(--accent);padding:.8rem 1.5rem;display:flex;gap:1.2rem;align-items:center}
 nav a{color:#fff;text-decoration:none} nav .sp{flex:1}
 main{max-width:960px;margin:1.5rem auto;padding:0 1rem}
 .card{background:var(--card);border:1px solid var(--line);border-radius:8px;padding:1rem;margin-bottom:1rem}
 table{width:100%;border-collapse:collapse} th,td{text-align:left;padding:.5rem;border-bottom:1px solid var(--line)}
 input,select{padding:.45rem;margin:.2rem 0;border:1px solid var(--line);border-radius:4px;background:var(--card);color:var(--fg)}
 button,.btn{background:var(--accent);color:#fff;border:0;border-radius:4px;padding:.45rem .9rem;cursor:pointer;text-decoration:none;display:inline-block}
 .danger{background:#a33} .err{color:#c33} label{display:block;margin-top:.5rem}
 .stats{display:flex;gap:1rem} .stats .card{flex:1;text-align:center;font-size:1.6rem}
 .filters{display:flex;gap:.5rem;flex-wrap:wrap;align-items:center;margin-bottom:1rem}
 th a{color:inherit;text-decoration:none} .pager{text-align:center} .muted{opacity:.7}
 .badge{font-size:.8rem;padding:.15rem .5rem;border-radius:99px;border:1px solid var(--line)}
 .st-draft{background:#8884} .st-validated{background:#27a4} .st-delivered{background:#2a24} .st-cancelled{background:#a334}
 footer{max-width:960px;margin:0 auto 1.5rem;padding:0 1rem;font-size:.8rem;opacity:.6}
</style></head><body>
<nav>
 <strong style="color:#fff">📚 Bibliothèque</strong>
 <?php if (user()): ?>
  <a href="/">Accueil</a><a href="/clients">Clients</a><a href="/livres">Livres</a><a href="/emprunts">Emprunts</a><a href="/produits">Produits</a><a href="/categories">Catégories</a><a href="/commandes">Commandes</a>
  <span class="sp"></span>
  <span style="color:#fff"><?= e(user()['login']) ?> (<?= e(user()['role']) ?>)</span>
  <a href="/logout">Déconnexion</a>
 <?php endif; ?>
</nav>
<main><?= $body ?></main>
<footer>Page générée en <?= (int)round((microtime(true) - ($GLOBALS['t0'] ?? microtime(true))) * 1000) ?> ms</footer>
<script>
// Recherche « en direct » : le formulaire GET est envoyé 400 ms après la dernière frappe,
// ou tout de suite quand on change une liste déroulante / une date.
document.querySelectorAll('form[data-live]').forEach(function (f) {
  f.querySelectorAll('input[type=search]').forEach(function (i) {
    var t; i.addEventListener('input', function () { clearTimeout(t); t = setTimeout(function () { f.requestSubmit(); }, 400); });
    if (i.value) { var v = i.value; i.focus(); i.value = ''; i.value = v; }   // remet le curseur à la fin après rechargement
  });
  f.querySelectorAll('select, input[type=date]').forEach(function (s) { s.addEventListener('change', function () { f.requestSubmit(); }); });
});
</script>
</body></html>
