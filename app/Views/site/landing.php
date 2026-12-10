<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="AgroClimat Smart aide les exploitants agricoles à suivre leur exploitation, météo, cultures, stocks et finances." />
    <meta name="theme-color" content="#1d4d35" />
    <title><?= esc($title) ?></title>
    <link rel="icon" href="<?= base_url('favicon.svg') ?>" type="image/svg+xml" />
    <link rel="manifest" href="<?= base_url('site.webmanifest') ?>" />
    <link rel="stylesheet" href="<?= base_url('landing.css?v=1') ?>" />
</head>
<body class="landing-page">
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="<?= site_url('/') ?>" aria-label="AgroClimat Smart accueil">
                <span class="brand-mark">A</span>
                <span>AgroClimat <strong>Smart</strong></span>
            </a>
            <nav class="main-nav" aria-label="Navigation principale">
                <a href="#solutions">Solutions</a>
                <a href="#avantages">Avantages</a>
                <a href="#approche">Approche</a>
            </nav>
            <div class="nav-actions">
                <a class="button button-secondary" href="<?= site_url('login') ?>">Connexion</a>
                <a class="button button-primary" href="<?= site_url('register') ?>">Créer un compte</a>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div class="hero-copy">
                    <p class="eyebrow">AgroClimat Smart</p>
                    <h1>Une exploitation agricole plus claire, plus rapide et plus rentable.</h1>
                    <p class="lead">
                        Centralisez vos cultures, votre cheptel, vos stocks, votre météo locale et votre comptabilité en un seul espace professionnel.
                    </p>
                    <div class="cta-row">
                        <a class="button button-primary" href="<?= site_url('register') ?>">Essayer gratuitement</a>
                        <a class="button button-secondary" href="<?= site_url('login') ?>">Se connecter</a>
                    </div>
                    <ul class="hero-trust" aria-label="Chiffres clés">
                        <li><strong>24/7</strong><span>Suivi</span></li>
                        <li><strong>4 modules</strong><span>Clés</span></li>
                        <li><strong>100%</strong><span>Privé</span></li>
                    </ul>
                </div>

                <div class="hero-panel" aria-label="Aperçu du tableau de bord">
                    <div class="panel-top">
                        <span class="status-pill">En ligne</span>
                        <span class="chip">Exploitation</span>
                    </div>
                    <div class="mini-card summary-card">
                        <div>
                            <p>Production</p>
                            <strong>+18.4%</strong>
                        </div>
                        <span>vs. précédent cycle</span>
                    </div>
                    <div class="mini-grid">
                        <article class="mini-card">
                            <span class="mini-label">Météo</span>
                            <strong>22°C</strong>
                            <small>Bonne fenêtre de travail</small>
                        </article>
                        <article class="mini-card">
                            <span class="mini-label">Stocks</span>
                            <strong>86%</strong>
                            <small>niveau actuel</small>
                        </article>
                    </div>
                    <div class="task-list">
                        <div class="task-item">
                            <span class="dot dot-green"></span>
                            <div>
                                <strong>Traitement sol</strong>
                                <small>Demain · Parcelle Nord</small>
                            </div>
                        </div>
                        <div class="task-item">
                            <span class="dot dot-amber"></span>
                            <div>
                                <strong>Réapprovisionnement</strong>
                                <small>Jeudi · Matières premières</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="stats-strip">
            <div class="container stats-grid" aria-label="Statistiques de l’application">
                <article>
                    <strong>12k+</strong>
                    <span>décisions d’exploitation suivies</span>
                </article>
                <article>
                    <strong>4</strong>
                    <span>modules de gestion</span>
                </article>
                <article>
                    <strong>3x</strong>
                    <span>plus rapide à analyser</span>
                </article>
                <article>
                    <strong>100%</strong>
                    <span>gestion privée par compte</span>
                </article>
            </div>
        </section>

        <section id="solutions" class="features section-spacing">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Solutions</p>
                    <h2>Chaque pilier de votre exploitation est couvert.</h2>
                </div>
                <div class="feature-grid">
                    <article class="feature-card">
                        <div class="icon-box green">🌾</div>
                        <h3>Parcelles & cultures</h3>
                        <p>Suivez surfaces, cultures, zones et cycles de production pour piloter chaque parcelle.</p>
                    </article>
                    <article class="feature-card">
                        <div class="icon-box amber">🐄</div>
                        <h3>Élevage</h3>
                        <p>Contrôlez troupeaux, effectifs, santé et performances par lot ou par animal.</p>
                    </article>
                    <article class="feature-card">
                        <div class="icon-box blue">📦</div>
                        <h3>Stocks</h3>
                        <p>Surveillez vos ingrédients, intrants et biens de production avec un suivi précis.</p>
                    </article>
                    <article class="feature-card">
                        <div class="icon-box violet">💰</div>
                        <h3>Finance</h3>
                        <p>Visualisez les opérations, coûts et revenus pour sécuriser votre trésorerie.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="avantages" class="section-spacing alt-bg">
            <div class="container split-layout">
                <div>
                    <p class="eyebrow">Pourquoi c’est utile</p>
                    <h2>Un système pensé pour la réalité du terrain.</h2>
                </div>
                <div class="check-list">
                    <div><span>✓</span> Prévisions météo locales et météo agricole</div>
                    <div><span>✓</span> Traçabilité des opérations et des lots</div>
                    <div><span>✓</span> Analyse rapide des données métiers</div>
                    <div><span>✓</span> Sécurité et confidentialité par utilisateur</div>
                </div>
            </div>
        </section>

        <section id="approche" class="section-spacing">
            <div class="container">
                <div class="section-heading narrow">
                    <p class="eyebrow">Approche</p>
                    <h2>Une plateforme simple à adopter, forte en résultats.</h2>
                </div>
                <div class="steps-grid">
                    <article>
                        <span>01</span>
                        <h3>Créez votre espace</h3>
                        <p>Configurez votre compte et votre exploitation en quelques minutes.</p>
                    </article>
                    <article>
                        <span>02</span>
                        <h3>Centralisez vos données</h3>
                        <p>Vos cultures, stocks, animaux et finances sont regroupés dans un même tableau de bord.</p>
                    </article>
                    <article>
                        <span>03</span>
                        <h3>Décidez mieux</h3>
                        <p>Accédez à des informations lisibles, utiles et prêtes à l’action.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="cta-section">
            <div class="container cta-box">
                <div>
                    <p class="eyebrow">Prêt à avancer?</p>
                    <h2>Accédez à votre espace et prenez le contrôle de votre exploitation.</h2>
                </div>
                <div class="cta-row">
                    <a class="button button-primary" href="<?= site_url('register') ?>">Créer un compte</a>
                    <a class="button button-secondary" href="<?= site_url('login') ?>">Se connecter</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-wrap">
            <p>© <?= date('Y') ?> AgroClimat Smart</p>
            <div>
                <a href="<?= site_url('login') ?>">Connexion</a>
                <a href="<?= site_url('register') ?>">Inscription</a>
            </div>
        </div>
    </footer>
</body>
</html>
