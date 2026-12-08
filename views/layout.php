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
</style></head><body>
<nav>
 <strong style="color:#fff">📚 Bibliothèque</strong>
 <?php if (user()): ?>
  <a href="/">Accueil</a><a href="/clients">Clients</a><a href="/livres">Livres</a><a href="/emprunts">Emprunts</a>
  <span class="sp"></span>
  <span style="color:#fff"><?= e(user()['login']) ?> (<?= e(user()['role']) ?>)</span>
  <a href="/logout">Déconnexion</a>
 <?php endif; ?>
</nav>
<main><?= $body ?></main>
</body></html>
