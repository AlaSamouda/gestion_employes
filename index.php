<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mila | Accueil</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/mila-common.css">
    <style>
        .hero {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 2rem;
            padding: 3rem 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.6);
            text-align: center;
        }

        .hero h1 {
            font-size: 2.2rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 1rem;
            letter-spacing: -0.5px;
        }

        .hero p {
            color: #475569;
            font-size: 1.05rem;
            max-width: 640px;
            margin: 0 auto 1.8rem;
            line-height: 1.6;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
        }

        .feature-card {
            background: white;
            border-radius: 1.5rem;
            padding: 1.8rem;
            box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.08);
            border: 1px solid #f1f5f9;
        }

        .feature-card .icon {
            font-size: 2rem;
            margin-bottom: 0.8rem;
        }

        .feature-card h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.5rem;
        }

        .feature-card p {
            color: #64748b;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .info-banner {
            margin-top: 2rem;
            background: #e0e7ff;
            border-radius: 1rem;
            padding: 1rem 1.5rem;
            color: #1e40af;
            font-size: 0.9rem;
            text-align: center;
        }
    </style>
</head>
<body>
<header class="dashboard-header">
    <div class="header-container">
        <a href="index.php" class="logo-area">
            <div class="logo-icon">M</div>
            <div>
                <span class="company-name">Mila</span>
                <span class="company-badge">RH</span>
            </div>
        </a>
        <nav class="nav-menu">
            <a href="index.php" class="nav-link active">Accueil</a>
            <a href="login.php" class="nav-link">Connexion</a>
        </nav>
        <a href="login.php" class="btn-primary">Se connecter</a>
    </div>
</header>

<main class="page-container">
    <section class="hero">
        <h1>Bienvenue sur Mila RH</h1>
        <p>
            Application de gestion des employés pour l'entreprise Mila.
            Consultez, ajoutez, modifiez et supprimez les fiches employés depuis un tableau de bord simple et moderne.
        </p>
        <div class="hero-actions">
            <a href="login.php" class="btn-primary">Accéder à l'application</a>
            <a href="login.php" class="btn-outline">Connexion administrateur</a>
        </div>
    </section>

    <section class="features">
        <article class="feature-card">
            <div class="icon">👥</div>
            <h3>Gestion des employés</h3>
            <p>Visualisez la liste complète des employés avec recherche par nom ou prénom.</p>
        </article>
        <article class="feature-card">
            <div class="icon">✏️</div>
            <h3>Modifications en direct</h3>
            <p>Ajoutez, modifiez ou supprimez des fiches sans recharger la page.</p>
        </article>
        <article class="feature-card">
            <div class="icon">🔒</div>
            <h3>Accès sécurisé</h3>
            <p>L'espace de gestion est réservé aux utilisateurs authentifiés.</p>
        </article>
    </section>

    <p class="info-banner">
        Pour accéder au tableau de bord, connectez-vous avec vos identifiants administrateur.
    </p>
</main>
</body>
</html>
