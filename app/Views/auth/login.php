<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f3f7ee">
  <title>Connexion · AgroClimat Smart</title>
  <link rel="stylesheet" href="<?= base_url('dashboard.css?v=8') ?>">
  <script src="<?= base_url('password-toggle.js?v=1') ?>" defer></script>
</head>
<body class="auth-page">
  <main class="auth-card">
    <a class="auth-brand" href="<?= site_url('login') ?>">AgroClimat <span>Smart</span> RCA</a>
    <p class="empty-eyebrow">ESPACE AGRICOLE</p>
    <h1>Bienvenue</h1>
    <p class="auth-intro">Connectez-vous pour retrouver les données de votre exploitation.</p>
    <?php if ($message = session()->getFlashdata('message')): ?><p class="action-feedback" role="status"><?= esc($message) ?></p><?php endif ?>
    <?php if ($error = session()->getFlashdata('error')): ?><p class="action-feedback is-error" role="alert"><?= esc($error) ?></p><?php endif ?>
    <?php if ($errors): ?><div class="action-feedback is-error" role="alert"><?php foreach ($errors as $error): ?><p><?= esc($error) ?></p><?php endforeach ?></div><?php endif ?>
    <form class="auth-form" method="post" action="<?= site_url('login') ?>">
      <?= csrf_field() ?>
      <label for="email">Adresse e-mail</label>
      <input id="email" name="email" type="email" autocomplete="username" maxlength="190" value="<?= esc($email) ?>" required>
      <label for="password">Mot de passe</label>
      <input id="password" name="password" type="password" autocomplete="current-password" maxlength="255" required>
      <button class="module-action" type="submit">Se connecter</button>
    </form>
    <p class="auth-switch">Pas encore de compte ? <a href="<?= site_url('register') ?>">Créer un compte</a></p>
  </main>
</body>
</html>
