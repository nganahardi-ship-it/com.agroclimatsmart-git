<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f3f7ee">
  <title>Mon profil · AgroClimat Smart</title>
  <link rel="stylesheet" href="<?= base_url('dashboard.css?v=7') ?>">
</head>
<body class="auth-page">
  <main class="auth-card">
    <a class="auth-brand" href="<?= site_url('dashboard') ?>">AgroClimat <span>Smart</span> RCA</a>
    <p class="empty-eyebrow">MON COMPTE</p>
    <h1>Mon profil</h1>
    <p class="auth-intro">Mettez à jour vos informations personnelles et celles de votre exploitation.</p>
    <?php if ($message = session()->getFlashdata('message')): ?><p class="action-feedback" role="status"><?= esc($message) ?></p><?php endif ?>
    <?php if ($errors): ?><div class="action-feedback is-error" role="alert"><?php foreach ($errors as $error): ?><p><?= esc($error) ?></p><?php endforeach ?></div><?php endif ?>
    <form class="auth-form" method="post" action="<?= site_url('account/profile') ?>">
      <?= csrf_field() ?>
      <label for="name">Nom complet</label>
      <input id="name" name="name" type="text" maxlength="100" value="<?= esc(old('name', $user['name'])) ?>" required>
      <label for="farm_name">Nom de l’exploitation</label>
      <input id="farm_name" name="farm_name" type="text" maxlength="120" value="<?= esc(old('farm_name', $user['farm_name'])) ?>">
      <label for="email">Adresse e-mail</label>
      <input id="email" name="email" type="email" maxlength="190" value="<?= esc(old('email', $user['email'])) ?>" required>
      <button class="module-action" type="submit">Enregistrer le profil</button>
    </form>
    <p class="auth-switch"><a href="<?= site_url('dashboard') ?>">Retour au tableau de bord</a> · <a href="<?= site_url('account/security') ?>">Sécurité du compte</a></p>
  </main>
</body>
</html>
