<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Erreur technique · AgroClimat Smart</title>
    <style>
        :root {
            --bg: #f4f7f1;
            --panel: #ffffff;
            --ink: #173225;
            --muted: #58715f;
            --green: #1d4d35;
            --green-2: #2f7a4f;
            --line: rgba(23, 50, 37, 0.09);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(180deg, var(--bg), #edf6ee);
            color: var(--ink);
        }
        .card {
            width: min(100%, 560px);
            padding: 48px 28px;
            text-align: center;
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 22px;
            box-shadow: 0 18px 50px rgba(21, 39, 28, 0.06);
        }
        .badge {
            display: inline-block;
            margin-bottom: 18px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(47, 122, 79, 0.12);
            color: var(--green-2);
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-size: 0.72rem;
        }
        h1 {
            margin: 0 0 12px;
            font-size: clamp(2.3rem, 4vw, 3rem);
            letter-spacing: -0.05em;
        }
        p {
            margin: 0;
            color: var(--muted);
            font-size: 1.02rem;
            line-height: 1.7;
        }
        a {
            display: inline-block;
            margin-top: 22px;
            padding: 0.9rem 1.3rem;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--green) 0%, var(--green-2) 100%);
            color: white;
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <main class="card">
        <div class="badge">AgroClimat Smart</div>
        <h1>Une erreur technique est survenue.</h1>
        <p>Nous avons signalé le problème et nous travaillons à le corriger. Vous pouvez réessayer plus tard ou revenir au tableau de bord.</p>
        <a href="/">Retour à l’accueil</a>
    </main>
</body>
</html>
