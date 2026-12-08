<div class="card" style="max-width:360px;margin:3rem auto">
 <h2>Connexion</h2>
 <?php if ($erreur): ?><p class="err"><?= e($erreur) ?></p><?php endif; ?>
 <form method="post" action="/login">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <label>Identifiant <input name="login" required autofocus></label>
  <label>Mot de passe <input type="password" name="password" required></label>
  <p><button>Se connecter</button> <a href="/register">Créer un compte</a></p>
 </form>
</div>
