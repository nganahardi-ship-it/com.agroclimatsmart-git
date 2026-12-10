<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f3f7ee">
  <title>Créer un compte · AgroClimat Smart</title>
  <link rel="stylesheet" href="<?= base_url('dashboard.css?v=8') ?>">
  <script src="<?= base_url('password-toggle.js?v=1') ?>" defer></script>
</head>
<body class="auth-page">
  <main class="auth-card">
    <a class="auth-brand" href="<?= site_url('/') ?>">AgroClimat <span>Smart</span> RCA</a>
    <p class="empty-eyebrow">NOUVEL ESPACE AGRICOLE</p>
    <h1>Créer votre compte</h1>
    <p class="auth-intro">Vos informations et opérations seront enregistrées dans votre espace privé.</p>
    <?php if ($errors): ?><div class="action-feedback is-error" role="alert"><?php foreach ($errors as $error): ?><p><?= esc($error) ?></p><?php endforeach ?></div><?php endif ?>
    <form class="auth-form" method="post" action="<?= site_url('register') ?>">
      <?= csrf_field() ?>
      <label for="name">Nom complet</label>
      <input id="name" name="name" type="text" autocomplete="name" maxlength="100" value="<?= esc(old('name')) ?>" required>
      <label for="farm_name">Nom de l’exploitation <span>(facultatif)</span></label>
      <input id="farm_name" name="farm_name" type="text" maxlength="120" value="<?= esc(old('farm_name')) ?>">
      <label for="email">Adresse e-mail</label>
      <input id="email" name="email" type="email" autocomplete="email" maxlength="190" value="<?= esc(old('email')) ?>" required>
      <label for="password">Mot de passe <span>(12 caractères minimum)</span></label>
      <input id="password" name="password" type="password" autocomplete="new-password" minlength="12" maxlength="255" required>
      <label for="password_confirmation">Confirmer le mot de passe</label>
      <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" maxlength="255" required>
      <button class="module-action" type="submit">Créer mon compte</button>
    </form>
    <p class="auth-switch">Déjà inscrit ? <a href="<?= site_url('login') ?>">Se connecter</a></p>
  </main>
</body>
</html>
