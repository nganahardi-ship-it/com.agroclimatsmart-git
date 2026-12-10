<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#f3f7ee" />
    <meta name="description" content="Votre exploitation agricole, météo et opérations en un coup d’œil." />
    <meta name="app-base-url" content="<?= rtrim(base_url(), '/') ?>/">
    <title>AgroClimat Smart RCA</title>
    <link rel="stylesheet" href="<?= base_url('dashboard.css?v=11') ?>" />
    <script src="<?= base_url('app.js?v=12') ?>" defer></script>
  </head>
  <body>

    <!-- En-tête principal : paramètres, compte utilisateur et création de notes -->
    <header class="topbar" id="topbar">
      <div class="welcome-row">
        <div class="settings-menu">
          <button class="settings-button" type="button" aria-label="Ouvrir les paramètres" aria-expanded="false" aria-controls="settings-panel">
            <span class="settings-glyph" aria-hidden="true"></span>
          </button>

          <!-- Paramètres -->
          <div class="settings-panel" id="settings-panel" hidden>
            <p class="settings-title">Paramètres</p>
            <p class="settings-section-label">Général</p>
            <a class="settings-option settings-command" href="#parametres">
              <span class="option-icon parameter-option" aria-hidden="true">⚙</span>
              <span><strong>Paramètres</strong><small>Préférences de l’exploitation</small></span>
            </a>
            <a class="settings-option settings-command" href="#calendrier">
              <span class="option-icon calendar-option" aria-hidden="true">□</span>
              <span><strong>Calendrier cultural</strong><small>Planifier selon la culture et la zone</small></span>
            </a>
            <p class="settings-section-label">Modules</p>
            <a class="settings-option settings-command" href="#elevage">
              <span class="option-icon livestock-option" aria-hidden="true">◌</span>
              <span><strong>Suivi Élevage</strong><small>Santé et suivi du cheptel</small></span>
            </a>
            <a class="settings-option settings-command" href="#materiel">
              <span class="option-icon machinery-option" aria-hidden="true">▣</span>
              <span><strong>Matériel &amp; Machinisme</strong><small>Disponibilité et maintenance</small></span>
            </a>
            <a class="settings-option settings-command" href="#finance">
              <span class="option-icon finance-option" aria-hidden="true">$</span>
              <span><strong>Finance &amp; Comptabilité</strong><small>Trésorerie et opérations</small></span>
            </a>
            <div class="settings-option language-option">
              <span class="option-icon language-option-icon" aria-hidden="true">文</span>
              <span><strong>Langue</strong><small>Choisir la langue de l’interface</small></span>
              <label class="visually-hidden" for="language-select">Langue de l’interface</label>
              <select class="settings-select" id="language-select">
                <option value="fr">Français</option>
                <option value="en">English</option>
                <option value="sg">Sängö</option>
              </select>
            </div>
            <!-- Notifications et audio -->
            <button class="settings-option settings-group-toggle" id="notification-audio-button" type="button" aria-expanded="false" aria-controls="notification-audio-options">
              <span class="option-icon notification-option" aria-hidden="true">●</span>
              <span><strong>Notifications et audio</strong><small>Gérer les alertes et les sons</small></span>
              <span class="settings-chevron" aria-hidden="true">›</span>
            </button>

            <div class="settings-suboptions" id="notification-audio-options" hidden>
              <button class="settings-option settings-command" id="notification-toggle" type="button" aria-pressed="true">
                <span class="option-icon notification-option" aria-hidden="true">●</span>
                <span><strong>Notifications</strong><small id="notification-status">Activées</small></span>
                <span class="sound-switch" aria-hidden="true"></span>
              </button>
              <button class="settings-option settings-command" id="audio-toggle" type="button" aria-pressed="false">
                <span class="option-icon audio-option" aria-hidden="true">◖</span>
                <span><strong>Assistance audio</strong><small id="audio-status">Désactivée</small></span>
                <span class="sound-switch" aria-hidden="true"></span>
              </button>
              <button class="settings-option settings-command" id="sound-toggle" type="button" aria-pressed="true">
                <span class="option-icon sound-option" aria-hidden="true">♫</span>
                <span><strong>Effets sonores</strong><small id="sound-status">Activés</small></span>
                <span class="sound-switch" aria-hidden="true"></span>
              </button>
            </div>
            <!-- Analyse -->
            <button class="settings-option settings-command" id="units-button" type="button" aria-haspopup="dialog">
              <span class="option-icon units-option" aria-hidden="true">°</span>
              <span><strong>Unités et localisation</strong><small>°C · km/h · <?= esc($user['farm_name'] ?: 'Exploitation') ?></small></span>
            </button>
            <a class="settings-option settings-command" href="#notes" id="note-button">
              <span class="option-icon note-option" aria-hidden="true">✎</span>
              <span><strong>Note</strong><small>Ajouter une note à l’exploitation</small></span>
            </a>

            <!-- Version -->
            <p class="settings-section-label">Version</p>
            <div class="settings-option settings-version">
              <span class="option-icon version-option" aria-hidden="true">v</span>
              <span>
                <strong>Version du logiciel</strong>
                <small>AgroClimat Smart · v.1.2.0</small>
              </span>
            </div>
          </div>
        </div>

        <!-- Compte -->
        <div class="welcome-account">
          <span class="welcome-copy"><span>Bienvenue</span><strong><?= esc($user['name']) ?></strong></span>
          <span class="connection-status is-online" id="connection-status" role="status">
            <span class="connection-dot" aria-hidden="true"></span>
            <span class="connection-label">En ligne</span>
          </span>
          <button class="account-button" id="account-button" type="button" aria-label="Ouvrir le compte" aria-expanded="false" aria-controls="account-panel">
            <span class="account-glyph" aria-hidden="true"></span>
            <span>Compte</span>
          </button>

          <!-- Profil -->
          <div class="account-panel" id="account-panel" hidden>
            <p class="settings-title">Mon compte</p>
            <div class="settings-option"><span class="option-icon account-option" aria-hidden="true">●</span><span><strong><?= esc($user['name']) ?></strong><small><?= esc($user['email']) ?> · <?= esc($user['farm_name'] ?: 'Exploitation') ?></small></span></div>
            <p class="settings-section-label">Options du compte</p>
            <a class="settings-option settings-command" href="<?= site_url('account/profile') ?>">
              <span class="option-icon profile-option" aria-hidden="true">●</span>
              <span><strong>Mon profil</strong><small>Modifier vos informations personnelles</small></span>
            </a>

            <a class="settings-option settings-command" href="<?= site_url('account/security') ?>">
              <span class="option-icon security-option" aria-hidden="true">⌁</span>
              <span><strong>Sécurité du compte</strong><small>Mot de passe et accès</small></span>
            </a>
              <form method="post" action="<?= site_url('logout') ?>">
              <?= csrf_field() ?>
              <button class="settings-option settings-command" type="submit">
                  <span class="option-icon logout-option" aria-hidden="true">↪</span>
                  <span><strong>Se déconnecter</strong><small>Quitter cet espace de travail</small></span>
              </button>
            </form>
          </div>
        </div>

        <!-- Note -->
        <div class="note-dialog" id="note-dialog" role="dialog" aria-modal="true" aria-labelledby="note-dialog-title" hidden>
          <form class="note-card" id="note-form">
            <div class="note-dialog-heading">
              <div>
                <p class="panel-label">MON EXPLOITATION</p>
                <h2 id="note-dialog-title">Ajouter une note</h2>
              </div>
              <button class="note-close" id="note-cancel-top" type="button" aria-label="Fermer la note">×</button>
            </div>
            <label class="note-label" for="note-title">Titre</label>
            <input class="note-title-input" id="note-title" maxlength="80" placeholder="Ex. Irrigation parcelle Nord" />
            <div class="note-meta-row">
              <label class="note-label" for="note-category">Catégorie</label>
              <select class="note-category" id="note-category">
                <option value="observation">Observation</option>
                <option value="tache">Tâche à faire</option>
                <option value="rappel">Rappel</option>
              </select>
                <label class="note-label" for="note-scope">Espace</label>
                <select class="note-category" id="note-scope">
                  <option value="exploitation">Exploitation</option>
                  <option value="general">Générale</option>
                </select>
              <span class="note-date" id="note-date">Nouvelle note</span>
            </div>
            <label class="note-label" for="note-input">Votre note</label>
            <textarea id="note-input" maxlength="500" placeholder="Ex. Vérifier l’irrigation de la parcelle Nord demain matin..."></textarea>
            <div class="note-footer">
              <small id="note-count">0 / 500</small>
              <div class="note-actions">
                <button class="note-cancel" id="note-cancel" type="button">Annuler</button>
                <button class="note-save" type="submit">Enregistrer</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </header>
    
    <!-- Tableau de bord principal de l'application AgroClimat Smart -->
    <main class="workspace" id="main-content">
      <section class="hero-scene" aria-label="Vue sur les terres agricoles" aria-roledescription="diaporama">
        <div class="hero-slides">
          <img class="hero-image hero-slide is-active" src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&amp;fit=crop&amp;w=1800&amp;q=85" alt="Champs cultivés sous un ciel lumineux" fetchpriority="high" />
          <img class="hero-image hero-slide" src="https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&amp;fit=crop&amp;w=1800&amp;q=85" alt="Récolte de légumes frais" loading="lazy" aria-hidden="true" />
          <img class="hero-image hero-slide" src="https://images.unsplash.com/photo-1499529112087-3cb3b73cec95?auto=format&amp;fit=crop&amp;w=1800&amp;q=85" alt="Parcelle agricole verdoyante" loading="lazy" aria-hidden="true" />
        </div>
        <div class="hero-controls" aria-label="Commandes du diaporama">
          <button class="hero-control" id="hero-previous" type="button" aria-label="Image précédente"><span aria-hidden="true">‹</span></button>
          <div class="hero-pagination" role="group" aria-label="Choisir une image">
            <button class="hero-indicator is-active" type="button" aria-label="Afficher l’image 1" aria-pressed="true"></button>
            <button class="hero-indicator" type="button" aria-label="Afficher l’image 2" aria-pressed="false"></button>
            <button class="hero-indicator" type="button" aria-label="Afficher l’image 3" aria-pressed="false"></button>
          </div>
          <button class="hero-control" id="hero-toggle" type="button" aria-label="Mettre le diaporama en pause"><span aria-hidden="true">Ⅱ</span></button>
          <button class="hero-control" id="hero-next" type="button" aria-label="Image suivante"><span aria-hidden="true">›</span></button>
        </div>
      </section>

      <?php if ($message || $errors): ?>
        <!-- Messages serveur affichés après une action (succès ou validation) -->
        <div class="server-feedback<?= $errors ? ' is-error' : '' ?>" role="<?= $errors ? 'alert' : 'status' ?>">
          <?php if ($message): ?><p><?= esc($message) ?></p><?php endif ?>
          <?php foreach ($errors as $error): ?><p><?= esc($error) ?></p><?php endforeach ?>
        </div>
      <?php endif ?>

      <!-- Contenu du tableau de bord et résumé de l'exploitation -->
      <div class="dashboard-content" id="dashboard-view" data-exploitation="maraichage" data-user-id="<?= esc($user['id']) ?>">
        <section class="executive-overview" aria-label="Vue d’ensemble de l’exploitation">
          <div class="overview-head">
            <div>
              <p class="panel-label">TABLEAU DE BORD</p>
              <h2>Vue d’ensemble</h2>
            </div>
            <span class="overview-badge">Semaine en cours</span>
          </div>
          <div class="overview-grid">
            <article class="overview-card highlight">
              <span class="overview-kicker">Performance</span>
              <h3>Exploitation saine</h3>
              <strong>89%</strong>
              <small>+7,4% vs. dernier cycle</small>
            </article>
            <article class="overview-card">
              <span class="overview-kicker">Météo</span>
              <h3>Prévisions</h3>
              <strong>22°C</strong>
              <small>Bonne fenêtre de travail</small>
            </article>
            <article class="overview-card">
              <span class="overview-kicker">Finance</span>
              <h3>Trésorerie</h3>
              <strong>€ 12.4k</strong>
              <small>Solde du mois</small>
            </article>
            <article class="overview-card">
              <span class="overview-kicker">Tâches</span>
              <h3>Actions urgentes</h3>
              <strong>06</strong>
              <small>À valider cette semaine</small>
            </article>
          </div>
          <div class="overview-actions" aria-label="Actions rapides">
            <button type="button" class="action-pill" data-create-record="parcelles-cultures">+ Nouvelle parcelle</button>
            <button type="button" class="action-pill" data-create-record="elevage">+ Nouveau lot</button>
            <button type="button" class="action-pill" data-create-record="stocks">+ Stock</button>
            <button type="button" class="action-pill" data-create-record="finance">+ Opération</button>
          </div>
        </section>

        <section class="status-grid" aria-label="État de l’exploitation">
          <article class="status-card soil">
            <span class="status-label">État du sol</span>
            <strong class="status-value">Aucune donnée</strong>
            <span class="status-icon" aria-hidden="true">🌱</span>
          </article>
          <article class="status-card weather">
            <span class="status-label">Météo</span>
            <strong class="status-value" id="weather-summary">Position requise</strong>
            <span class="status-icon" aria-hidden="true">☀️</span>
          </article>
          <article class="status-card air">
            <span class="status-label">Qualité de l’air</span>
            <strong class="status-value">Aucune donnée</strong>
            <span class="status-icon" aria-hidden="true">🍃</span>
          </article>
        </section>

        <section class="content-section farms-section" aria-labelledby="farm-types-title">
          <div class="section-heading">
            <h2 id="farm-types-title">Type d’exploitation</h2>
            <button class="section-link" type="button">Voir les types</button>
          </div>
          <div class="farm-list" aria-label="Types d’exploitation disponibles">
            <button class="farm-card is-selected" type="button" aria-pressed="true" data-exploitation="maraichage">
              <span class="farm-image-wrap">
                <img class="farm-image" src="https://images.unsplash.com/photo-1499529112087-3cb3b73cec95?auto=format&fit=crop&w=600&h=450&q=80" alt="" />
              </span>
              <span class="farm-name">Maraîchage</span>
              <span class="farm-type">Légumes frais et horticulture</span>
            </button>
            <button class="farm-card" type="button" aria-pressed="false" data-exploitation="grandes-cultures">
              <span class="farm-image-wrap">
                <img class="farm-image" src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=600&h=450&q=80" alt="" />
              </span>
              <span class="farm-name">Grandes cultures</span>
              <span class="farm-type">Céréales et oléagineux</span>
            </button>
            <button class="farm-card" type="button" aria-pressed="false" data-exploitation="elevage">
              <span class="farm-image-wrap">
                <img class="farm-image" src="https://images.unsplash.com/photo-1499529112087-3cb3b73cec95?auto=format&fit=crop&w=600&h=450&q=80&sat=-40" alt="" />
              </span>
              <span class="farm-name">Élevage mixte</span>
              <span class="farm-type">Bovins et cultures fourragères</span>
            </button>
          </div>
        </section>

        <section class="content-section climate-section" aria-labelledby="climate-title">
          <div class="section-heading">
            <div>
              <p class="section-kicker">DÉCISIONS AGRONOMIQUES</p>
              <h2 id="climate-title">Climat &amp; conditions de travail</h2>
            </div>
            <span class="live-status">Données disponibles après activation de la position</span>
          </div>

          <div class="climate-grid">
            <section class="climate-panel forecast-panel" aria-labelledby="forecast-title">
              <div class="panel-heading">
                <div>
                  <p class="panel-label">PRÉVISIONS LOCALES</p>
                  <h3 id="forecast-title">Météo agricole</h3>
                </div>
                <div class="weather-panel-actions"><button class="weather-location-button" id="weather-location-button" type="button">Ma position</button><span class="panel-icon" aria-hidden="true">☼</span></div>
              </div>
              <p class="weather-source" id="weather-source-status">Aucune donnée météo · Activez la position pour charger les prévisions locales.</p>
              <div class="forecast-horizons">
                <article class="horizon-card horizon-primary">
                  <span>Prochains 3 jours</span>
                  <strong id="rain-three-days">—</strong>
                  <small>de pluie attendue</small>
                </article>
                <article class="horizon-card">
                  <span>Prochains 7 jours</span>
                  <strong id="rain-seven-days">—</strong>
                  <small>de pluie attendue</small>
                </article>
              </div>
              <div class="forecast-list" aria-label="Prévisions météo à sept jours">
                <div class="forecast-row forecast-header" aria-hidden="true">
                  <span>Jour</span><span>Pluie</span><span>Vent</span>
                </div>
                <p class="weather-empty" id="forecast-empty">Les prévisions s’afficheront ici après activation de la position.</p>
                <div id="forecast-rows"></div>
              </div>
            </section>

            <section class="climate-panel radar-panel" aria-labelledby="radar-title">
              <div class="panel-heading">
                <div>
                  <p class="panel-label">LOCALISATION</p>
                  <h3 id="radar-title">Votre zone</h3>
                </div>
                <span class="radar-live" id="weather-location-state">Inactive</span>
              </div>
              <div class="climate-empty">
                <span class="climate-empty-icon" aria-hidden="true">⌖</span>
                <p id="weather-location-summary">Activez la position pour charger les prévisions locales.</p>
              </div>
            </section>

            <section class="climate-panel treatment-panel" aria-labelledby="treatment-title">

              <div class="panel-heading">
                <div>
                  <p class="panel-label">AIDE À LA DÉCISION</p>
                  <h3 id="treatment-title">Fenêtres de traitement</h3>
                </div>
                <span class="panel-icon" aria-hidden="true">✓</span>
              </div>

              <div class="climate-empty">
                <p>Les recommandations apparaîtront lorsque des données locales seront disponibles.</p>
              </div>

            </section>

            <section class="climate-panel stations-panel" aria-labelledby="stations-title">
              <div class="panel-heading">
                <div>
                  <p class="panel-label">RÉSEAU CONNECTÉ</p>
                  <h3 id="stations-title">Stations de sol</h3>
                </div>
                <span class="connected-status">Aucune station</span>
              </div>
              <div class="climate-empty">
                <p>Aucune station de sol n’est enregistrée pour cette exploitation.</p>
              </div>
            </section>
          </div>
        </section>

      </div>

      <!-- Vue vide affichée lorsqu'un module n'a pas encore de contenu -->
      <section class="empty-view" id="empty-view" aria-live="polite" hidden>
        <p class="empty-eyebrow">MON EXPLOITATION</p>
        <h1 id="page-title">Parcelles</h1>
        <div class="blank-page" aria-label="Espace de travail vide"></div>
      </section>

      <!-- Vue des paramètres de configuration de l'exploitation -->
      <section class="settings-view" id="parameters-view" aria-labelledby="parameters-title" hidden>
        <p class="empty-eyebrow">CONFIGURATION</p>
        <h1 id="parameters-title">Paramètres</h1>
        <div class="settings-view-grid">
          <button class="settings-card" id="farm-preferences-card" type="button"><span class="settings-card-icon parameter-view-icon">⚙</span><div><strong>Préférences de l’exploitation</strong><small>Gérer les réglages généraux de votre espace agricole</small></div><span class="settings-chevron" aria-hidden="true">›</span></button>
          <button class="settings-card" id="exploitation-picker-card" type="button"><span class="settings-card-icon">⌁</span><div><strong>Type d’exploitation actif</strong><small>Les thèmes et indicateurs suivent le type sélectionné</small></div><span class="settings-chevron" aria-hidden="true">›</span></button>
          <article class="settings-card"><span class="settings-card-icon version-settings-icon">v</span><div><strong>AgroClimat Smart</strong><small>Version du logiciel : v1.0.0</small></div><span class="settings-chevron" aria-hidden="true">›</span></article>
        </div>
      </section>

      <!-- Module de gestion des parcelles et cultures -->
      <section class="module-view" data-module-view="parcelles-cultures" aria-labelledby="parcels-view-title" hidden>
        <div class="module-header">
          <div><p class="empty-eyebrow">PRODUCTION</p><h1 id="parcels-view-title">Gestion des Parcelles &amp; Cultures</h1>
            <p class="module-intro">Pilotez les surfaces, les rotations et l’état de vos cultures.</p>
          </div>
          <button class="module-action" type="button" data-create-record="parcelles-cultures">+ Nouvelle parcelle</button>
        </div>
        <div class="module-stats"><article><span>Surface déclarée</span>
          <strong><?= esc(number_format($moduleStats['parcels']['area'], 1, ',', ' ')) ?> ha</strong><small>Total de vos parcelles</small>
        </article>
        <article><span>Parcelles enregistrées</span><strong><?= esc($moduleStats['parcels']['count']) ?></strong>
          <small>Dans votre exploitation</small>
        </article>
        <article><span>Prochaine récolte</span><strong>—</strong>
          <small>Non renseignée</small>
        </article>
      </div>
        <?php if ($moduleStats['parcels']['count'] > 0): ?>
        <div class="module-table-wrap">
          <div class="module-table-heading"><h2>Parcelles suivies</h2><span>Vos données</span>
          </div>
          <div class="module-table">
            <div class="table-row table-head">
              <span>Parcelle</span>
              <span>Culture</span>
              <span>Surface</span>
              <span>État</span>
              <span>Actions</span>
            </div>
            <?php foreach ($recordsByType['parcelles-cultures'] ?? [] as $record): ?>
              <div class="table-row"><strong><?= esc($record['data']['name']) ?></strong><span><?= esc($record['data']['crop']) ?></span><span><?= esc($record['data']['area']) ?> ha</span><b>Enregistré</b><?= view('partials/record_actions', ['record' => $record, 'type' => 'parcelles-cultures']) ?></div>
            <?php endforeach ?>
          </div>
        </div>
        <?php else: ?>
          <?= view('partials/module_empty_state', [
              'emptyTitle' => 'Aucune parcelle enregistrée',
              'emptyMessage' => 'Ajoutez vos parcelles et leurs cultures pour commencer le suivi.',
              'recordType' => 'parcelles-cultures',
              'buttonLabel' => 'Ajouter ma première parcelle',
          ]) ?>
        <?php endif ?>
      </section>

      <!-- Module de suivi de l'élevage -->
      <section class="module-view" data-module-view="elevage" aria-labelledby="livestock-view-title" hidden>
        <div class="module-header"><div><p class="empty-eyebrow">ÉLEVAGE</p><h1 id="livestock-view-title">Suivi Élevage</h1><p class="module-intro">Suivez la santé, l’alimentation et les mouvements du cheptel.</p></div><button class="module-action" type="button" data-create-record="elevage">+ Ajouter un lot</button></div>
        <div class="module-stats"><article><span>Animaux déclarés</span><strong><?= esc(number_format($moduleStats['livestock']['animals'], 0, ',', ' ')) ?></strong><small>Total de vos lots</small></article><article><span>Lots enregistrés</span><strong><?= esc($moduleStats['livestock']['lots']) ?></strong><small>Dans votre exploitation</small></article><article><span>Suivi sanitaire</span><strong>—</strong><small>À renseigner</small></article></div>
        
        <div class="module-list">
          <div class="module-table-heading">
            <h2>Lots d’élevage</h2><span>Vos données</span>
          </div>
          <?php if ($moduleStats['livestock']['lots'] === 0): ?>
            <?= view('partials/module_empty_state', [
                'emptyTitle' => 'Aucun lot enregistré',
                'emptyMessage' => 'Ajoutez vos animaux et vos lots pour commencer le suivi de l’élevage.',
                'recordType' => 'elevage',
                'buttonLabel' => 'Ajouter mon premier lot',
            ]) ?>
          <?php endif ?>
          <?php foreach ($recordsByType['elevage'] ?? [] as $record): ?>
            <div class="livestock-row"><span class="module-avatar cattle">+</span><div><strong><?= esc($record['data']['name']) ?></strong><small><?= esc($record['data']['count']) ?> animaux · <?= esc($record['data']['animal']) ?></small></div><b>Enregistré</b><?= view('partials/record_actions', ['record' => $record, 'type' => 'elevage']) ?></div>
          <?php endforeach ?>
        </div>
      </section>

      <!-- Module de gestion des stocks et approvisionnements -->
      <section class="module-view" data-module-view="stocks" aria-labelledby="stocks-view-title" hidden>
        <div class="module-header"><div><p class="empty-eyebrow">LOGISTIQUE</p><h1 id="stocks-view-title">Stocks &amp; Approvisionnements</h1><p class="module-intro">Anticipez les besoins et gardez vos intrants disponibles au bon moment.</p></div><button class="module-action" type="button" data-create-record="stocks">+ Nouvel approvisionnement</button></div>
        <div class="module-stats"><article><span>Valeur des stocks</span><strong>—</strong><small>Non calculée</small></article><article><span>Articles suivis</span><strong><?= esc($moduleStats['stocks']['items']) ?></strong><small><?= esc($moduleStats['stocks']['categories']) ?> catégorie(s) renseignée(s)</small></article><article><span>Alertes de seuil</span><strong>—</strong><small>Non configurées</small></article></div>
        <?php if ($moduleStats['stocks']['items'] > 0): ?>
        <div class="module-table-wrap"><div class="module-table-heading"><h2>Articles enregistrés</h2><span>Vos stocks</span></div><div class="module-table"><div class="table-row table-head"><span>Article</span><span>Catégorie</span><span>Quantité</span><span>État</span><span>Actions</span></div><?php foreach ($recordsByType['stocks'] ?? [] as $record): ?><div class="table-row"><strong><?= esc($record['data']['name']) ?></strong><span><?= esc($record['data']['category']) ?></span><span><?= esc($record['data']['quantity']) ?></span><b class="state-good">Enregistré</b><?= view('partials/record_actions', ['record' => $record, 'type' => 'stocks']) ?></div><?php endforeach ?></div></div>
        <?php else: ?>
          <?= view('partials/module_empty_state', [
              'emptyTitle' => 'Aucun article en stock',
              'emptyMessage' => 'Ajoutez vos stocks et approvisionnements pour suivre vos quantités.',
              'recordType' => 'stocks',
              'buttonLabel' => 'Ajouter un article',
          ]) ?>
        <?php endif ?>
      </section>

      <!-- Module de gestion du matériel et du machinisme -->
      <section class="module-view" data-module-view="materiel" aria-labelledby="machinery-view-title" hidden>
        <div class="module-header">
          <div><p class="empty-eyebrow">PARC TECHNIQUE</p>
            <h1 id="machinery-view-title">Matériel &amp; Machinisme</h1>
            <p class="module-intro">Visualisez la disponibilité, les heures et la maintenance de vos équipements.</p>
          </div>
          <button class="module-action" type="button" data-create-record="materiel">+ Ajouter un matériel</button>
        </div>
        <div class="module-stats">
          <article><span>Équipements</span><strong><?= esc($moduleStats['machinery']['items']) ?></strong>
            <small>Dans votre exploitation</small>
          </article>
          <article><span>Heures déclarées</span><strong><?= esc(number_format($moduleStats['machinery']['hours'], 1, ',', ' ')) ?> h</strong>
            <small>Total de vos équipements</small>
          </article>
          <article><span>Maintenance</span><strong>—</strong>
            <small>Non suivie</small>
          </article>
        </div>
        <div class="module-list"><div class="module-table-heading"><h2>Parc matériel</h2><span>Équipements enregistrés</span></div>
          <?php if ($moduleStats['machinery']['items'] === 0): ?>
            <?= view('partials/module_empty_state', [
                'emptyTitle' => 'Aucun matériel enregistré',
                'emptyMessage' => 'Ajoutez vos équipements pour suivre leur utilisation.',
                'recordType' => 'materiel',
                'buttonLabel' => 'Ajouter un matériel',
            ]) ?>
          <?php endif ?>
          <?php foreach ($recordsByType['materiel'] ?? [] as $record): ?>
            <div class="machine-row"><span class="machine-icon" aria-hidden="true">▣</span><div><strong><?= esc($record['data']['name']) ?></strong><small><?= esc($record['data']['hours']) ?> h · heures déclarées</small></div><b class="state-watch"><?= esc($record['data']['status']) ?></b><?= view('partials/record_actions', ['record' => $record, 'type' => 'materiel']) ?></div>
          <?php endforeach ?>
        </div>
      </section>

      <!-- Module de comptabilité et de suivi financier -->
      <section class="module-view" data-module-view="finance" aria-labelledby="finance-view-title" hidden>
        <div class="module-header">
          <div><p class="empty-eyebrow">PILOTAGE</p><h1 id="finance-view-title">Finance &amp; Comptabilité</h1>
            <p class="module-intro">Suivez la trésorerie, les charges et les résultats de l’exploitation.</p>
          </div>
          <button class="module-action" type="button" data-create-record="finance">+ Nouvelle opération</button>
        </div>
        <div class="module-stats">
          <article><span>Opérations enregistrées</span><strong><?= esc($moduleStats['finance']['operations']) ?></strong>
            <small>Dans votre comptabilité</small>
          </article>
          <article><span>Total des montants saisis</span><strong><?= esc(number_format($moduleStats['finance']['amount'], 2, ',', ' ')) ?> €</strong>
            <small>Somme des opérations déclarées</small>
          </article>
          <article><span>Dernière opération</span><strong><?= esc($moduleStats['finance']['lastDate'] ?: '—') ?></strong><small>Date saisie par vous</small>
          </article>
        </div>
        <?php if ($moduleStats['finance']['operations'] > 0): ?>
        <div class="module-table-wrap">
          <div class="module-table-heading"><h2>Dernières opérations</h2><span><?= esc($moduleStats['finance']['operations']) ?> opération(s)</span>
          </div>
          <div class="module-table">
            <div class="table-row table-head">
              <span>Libellé</span>
              <span>Catégorie</span>
              <span>Date</span>
              <span>Montant</span>
              <span>Actions</span>
            </div>
            <?php foreach ($recordsByType['finance'] ?? [] as $record): ?>            <div class="table-row"><strong><?= esc($record['data']['name']) ?></strong><span>Opération</span><span><?= esc($record['data']['date']) ?></span><b><?= esc($record['data']['amount']) ?> €</b><?= view('partials/record_actions', ['record' => $record, 'type' => 'finance']) ?></div><?php endforeach ?>
          </div>
        </div>
          <?php else: ?>
            <?= view('partials/module_empty_state', [
                'emptyTitle' => 'Aucune opération enregistrée',
                'emptyMessage' => 'Ajoutez vos recettes et dépenses pour commencer le suivi financier.',
                'recordType' => 'finance',
                'buttonLabel' => 'Ajouter une opération',
            ]) ?>
          <?php endif ?>
      </section>

      <!-- Module bloc-notes pour observations, tâches et rappels -->
      <section class="module-view notes-view" data-module-view="notes" aria-labelledby="notes-view-title" hidden>
        <header class="notes-app-header">
          <button class="notes-icon-button" id="notes-nav-toggle" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="notes-nav-menu">☰</button>
          <a class="notes-exit-visible" href="#accueil">Quitter</a>
          <div class="notes-nav-menu" id="notes-nav-menu" hidden>
            <a class="notes-current-link" href="#notes">Bloc-notes</a>
            <div class="notes-menu-stats">
              <div><span>Notes locales</span><strong id="notes-view-count">0</strong></div>
              <div><span>Dernière mise à jour</span><strong id="notes-last-update">—</strong></div>
            </div>
            <div class="notes-menu-actions">
              <button id="recently-deleted-option" type="button"><span aria-hidden="true">↶</span>Supprimé récemment</button>
              <button id="archived-option" type="button"><span aria-hidden="true">▱</span>Archivé</button>
            </div>
          </div>
          <div class="notes-tab-switch" role="tablist" aria-label="Type de contenu">
            <button class="is-active" id="notes-tab" type="button" role="tab" aria-selected="true">Note</button>
            <button id="tasks-tab" type="button" role="tab" aria-selected="false">Tâches</button>
          </div>
          <span class="notes-offline-badge"><span aria-hidden="true"></span>Hors ligne disponible</span>
        </header>
        <div class="notes-page-heading">
          <div>
            <p class="empty-eyebrow">MON ESPACE</p>
            <h1 id="notes-view-title">Bloc-notes</h1>
            <p class="module-intro">Gardez vos observations, tâches et rappels agricoles au même endroit.</p>
          </div>
          <button class="module-action" id="notes-new-button" type="button">+ Nouvelle note</button>
        </div>
        <div class="notes-view-toolbar"><label class="notes-search-label" for="notes-search">Rechercher</label><input id="notes-search" type="search" placeholder="Rechercher dans les notes de l’exploitation" /></div>
        <div class="note-view-empty" id="note-view-empty" hidden>
          <span class="note-empty-icon" aria-hidden="true">✎</span>
          <h2>Aucune note pour le moment</h2>
          <p>Créez une note pour suivre une observation ou une tâche dans l’exploitation.</p>
          <button class="module-action" id="notes-empty-button" type="button">Créer ma première note</button>
        </div>
        <div class="notes-list" id="notes-list"></div>
      </section>

      <!-- Module de planification des cultures et du calendrier cultural -->
      <section class="module-view crop-calendar-view" data-module-view="calendrier" aria-labelledby="crop-calendar-title" hidden>
        <div class="module-header">
          <div>
            <p class="empty-eyebrow">PLANIFICATION CULTURALE</p>
            <h1 id="crop-calendar-title">Calendrier cultural</h1>
            <p class="module-intro">Adaptez les étapes de production à votre variété et à votre zone.</p>
          </div>
          <span class="calendar-zone-status" id="calendar-zone-status">Zone : non définie</span>
        </div>
        <div class="calendar-controls" aria-label="Configuration du calendrier cultural">
          <label><span>Culture</span><select id="crop-select"><option value="rice">Riz</option><option value="maize">Maïs</option><option value="vegetables">Maraîchage</option></select></label>
          <label><span>Variété</span><select id="variety-select"></select></label>
          <label><span>Zone</span><select id="zone-select"><option value="">Sélectionner une zone</option><option value="bangui">Bangui · zone centrale</option><option value="savanes">Zone de savanes</option><option value="riviere">Bas-fonds et rivières</option></select></label>
        </div>
        <div class="calendar-summary"><strong id="crop-cycle-title">Riz · cycle indicatif</strong><span id="crop-cycle-note">Modèle de planification à ajuster aux conditions locales</span></div>
        <div class="crop-timeline" id="crop-timeline" aria-label="Étapes du cycle cultural">
          <article class="crop-stage"><span class="crop-stage-index">01</span><div><strong>Préparation</strong><small>Jours 1 à 14</small></div></article>
          <article class="crop-stage"><span class="crop-stage-index">02</span><div><strong>Semis</strong><small>Jours 15 à 20</small></div></article>
          <article class="crop-stage"><span class="crop-stage-index">03</span><div><strong>Croissance</strong><small>Jours 21 à 85</small></div></article>
          <article class="crop-stage"><span class="crop-stage-index">04</span><div><strong>Récolte</strong><small>Jours 86 à 120</small></div></article>
        </div>
      </section>

      <!-- Module de mise en relation sur le marché agricole -->
      <section class="module-view marketplace-view" data-module-view="marche" aria-labelledby="market-view-title" hidden>
        <div class="module-header">
          <div>
            <p class="empty-eyebrow">MISE EN RELATION</p>
            <h1 id="market-view-title">Marché agricole</h1>
            <p class="module-intro">Trouvez un acheteur, une coopérative ou un prestataire près de votre exploitation.</p>
          </div>
          <button class="module-action" id="publish-listing" type="button" data-create-record="marche">+ Publier une annonce</button>
        </div>
        <div class="market-toolbar">
          <div class="market-summary"><strong><?= esc($moduleStats['market']['listings']) ?> annonce(s) de votre exploitation</strong><span>Pas d’annonces externes disponibles</span></div>
          <label for="market-filter">Afficher</label>
          <select class="market-filter" id="market-filter">
            <option value="all">Toutes les annonces</option>
            <option value="buy">Acheteurs</option>
            <option value="cooperative">Coopératives</option>
            <option value="service">Prestataires</option>
          </select>
        </div>
        <div class="market-list" id="market-list">
          <?php foreach ($recordsByType['marche'] ?? [] as $record): ?><article class="market-card" data-market-type="service"><div class="market-card-top"><span class="market-kind market-kind-service">ANNONCE</span><span class="market-distance">Votre exploitation</span></div><h2><?= esc($record['data']['name']) ?></h2><p><?= esc($record['data']['details']) ?> · <?= esc($record['data']['quantity']) ?></p><div class="market-card-bottom"><span><strong><?= esc($user['farm_name'] ?: $user['name']) ?></strong><small>Annonce créée par vous</small></span><?= view('partials/record_actions', ['record' => $record, 'type' => 'marche']) ?></div></article><?php endforeach ?>
          <?php if ($moduleStats['market']['listings'] === 0): ?>
            <?= view('partials/module_empty_state', [
                'emptyTitle' => 'Aucune annonce publiée',
                'emptyMessage' => 'Publiez une annonce pour la rendre visible dans votre espace marché.',
                'recordType' => 'marche',
                'buttonLabel' => 'Publier une annonce',
            ]) ?>
          <?php endif ?>
        </div>
      </section>

      <!-- Boîte de dialogue générique pour les actions rapides d'un module -->
      <div class="action-dialog" id="action-dialog" role="dialog" aria-modal="true" aria-labelledby="action-dialog-title" hidden>
        <form class="action-dialog-card" id="action-form" method="post" data-action-base="<?= site_url('actions') ?>">
          <?= csrf_field() ?>
          <div class="note-dialog-heading"><div><p class="panel-label">MON EXPLOITATION</p><h2 id="action-dialog-title"></h2></div><button class="note-close" id="action-close" type="button" aria-label="Fermer">×</button></div>
          <p class="messenger-note" id="messenger-note" hidden>Le message sera prérempli dans l’application choisie. Vous pourrez sélectionner le destinataire et confirmer l’envoi depuis cette application.</p>
          <div class="action-form-fields" id="action-form-fields"></div>
          <div class="note-actions"><button class="note-cancel" id="action-cancel" type="button">Annuler</button><button class="note-save" type="submit">Enregistrer</button></div>
        </form>
      </div>
      <form id="record-delete-form" method="post" data-action-base="<?= site_url('actions/record') ?>" hidden>
        <?= csrf_field() ?>
      </form>
      <!-- Dialogue de préférences utilisateur pour les unités et la localisation -->
      <div class="action-dialog" id="preferences-dialog" role="dialog" aria-modal="true" aria-labelledby="preferences-title" hidden>
        <form class="action-dialog-card" id="preferences-form">
          <div class="note-dialog-heading"><div><p class="panel-label">CONFIGURATION</p><h2 id="preferences-title">Unités et localisation</h2></div><button class="note-close" id="preferences-close" type="button" aria-label="Fermer">×</button></div>
          <label class="note-label" for="preferences-zone">Zone de l’exploitation</label>
          <select id="preferences-zone" class="note-category"><option value="">Sélectionner une zone</option><option>Bangui · zone centrale</option><option>Zone de savanes</option><option>Bas-fonds et rivières</option></select>
          <p class="auth-intro">Les prévisions affichent actuellement les unités métriques (°C, km/h).</p>
          <div class="note-actions"><button class="note-cancel" id="preferences-cancel" type="button">Annuler</button><button class="note-save" type="submit">Enregistrer</button></div>
        </form>
      </div>

    </main>

      <!-- Navigation principale du tableau de bord -->
    <footer class="bottom-bar">

      <!-- Menu -->
      <nav class="main-menu" aria-label="Menu principal">

        <!-- Tableau de bord -->
        <a class="menu-item is-active" href="#accueil" data-page="Tableau de bord" aria-current="page">
          <span class="menu-glyph glyph-home" aria-hidden="true"></span>
          <span>Tableau de bord</span>
        </a>

        <!-- Gestion des parcelles et Cultures -->
        <a class="menu-item" href="#parcelles-cultures" data-page="Gestion des Parcelles &amp; Cultures">
          <span class="menu-glyph glyph-fields" aria-hidden="true"></span>
          <span>Gestion des Parcelles &amp; Cultures</span>
        </a>

        <!-- Approvisionnements -->
        <a class="menu-item" href="#stocks" data-page="Stocks &amp; Approvisionnements">
          <span class="menu-glyph glyph-stocks" aria-hidden="true"></span>
          <span>Stocks &amp; Approvisionnements</span>
        </a>

        <!-- Marché agricole -->
        <a class="menu-item" href="#marche" data-page="Marché agricole">
          <span class="menu-glyph glyph-market" aria-hidden="true"></span>
          <span>Marché agricole</span>
        </a>

      </nav>
    </footer>
</body>
</html>
