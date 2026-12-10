<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f3f7ee">
  <title>Sécurité du compte · AgroClimat Smart</title>
  <link rel="stylesheet" href="<?= base_url('dashboard.css?v=8') ?>">
  <script src="<?= base_url('password-toggle.js?v=1') ?>" defer></script>
</head>
<body class="auth-page">
  <main class="auth-card">
    <a class="auth-brand" href="<?= site_url('dashboard') ?>">AgroClimat <span>Smart</span> RCA</a>
    <p class="empty-eyebrow">MON COMPTE</p>
    <h1>Sécurité du compte</h1>
    <p class="auth-intro">Choisissez un mot de passe robuste d’au moins 12 caractères.</p>
    <?php if ($message = session()->getFlashdata('message')): ?><p class="action-feedback" role="status"><?= esc($message) ?></p><?php endif ?>
    <?php if ($errors): ?><div class="action-feedback is-error" role="alert"><?php foreach ($errors as $error): ?><p><?= esc($error) ?></p><?php endforeach ?></div><?php endif ?>
    <form class="auth-form" method="post" action="<?= site_url('account/security') ?>">
      <?= csrf_field() ?>
      <label for="current_password">Mot de passe actuel</label>
      <input id="current_password" name="current_password" type="password" autocomplete="current-password" maxlength="255" required>
      <label for="password">Nouveau mot de passe</label>
      <input id="password" name="password" type="password" autocomplete="new-password" minlength="12" maxlength="255" required>
      <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
      <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" maxlength="255" required>
      <button class="module-action" type="submit">Modifier le mot de passe</button>
    </form>

    <div class="danger-zone">
      <p class="empty-eyebrow">ZONE SENSITIVE</p>
      <h2>Supprimer mon compte</h2>
      <p>Cette action supprimera définitivement votre compte ainsi que vos données d’exploitation associées.</p>
      <form class="auth-form" method="post" action="<?= site_url('account/delete') ?>" onsubmit="return confirm('Voulez-vous vraiment supprimer définitivement votre compte ?');">
        <?= csrf_field() ?>
        <label for="delete_password">Confirmer avec votre mot de passe actuel</label>
        <input id="delete_password" name="current_password" type="password" autocomplete="current-password" maxlength="255" required>
        <button class="module-action is-danger" type="submit">Supprimer mon compte</button>
      </form>
    </div>

    <p class="auth-switch"><a href="<?= site_url('dashboard') ?>">Retour au tableau de bord</a> · <a href="<?= site_url('account/profile') ?>">Mon profil</a></p>
  </main>
</body>
</html>
