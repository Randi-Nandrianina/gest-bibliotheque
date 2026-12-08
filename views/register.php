<div class="card" style="max-width:360px;margin:3rem auto">
 <h2>Inscription</h2>
 <?php if ($erreur): ?><p class="err"><?= e($erreur) ?></p><?php endif; ?>
 <form method="post" action="/register">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <label>Identifiant <input name="login" value="<?= e($login) ?>" required autofocus></label>
  <label>Mot de passe (8 caractères min.) <input type="password" name="password" required></label>
  <label>Confirmer le mot de passe <input type="password" name="password2" required></label>
  <p><button>Créer mon compte</button> <a href="/login">Déjà inscrit ?</a></p>
 </form>
</div>
