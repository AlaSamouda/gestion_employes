<?php
require_once 'auth.php';
redirectIfLoggedIn();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'connexion.php';
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$con) {
        $error = 'Impossible de se connecter à la base de données.';
    } elseif ($username === '' || $password === '') {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $user = authenticateUser($con, $username, $password);
        if ($user) {
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nom_complet'] = $user['nom_complet'] ?? $user['username'];
            $_SESSION['role'] = $user['role'] ?? 'user';
            header('Location: gestion.php');
            exit;
        }
        $error = 'Identifiants incorrects. Veuillez réessayer.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mila | Connexion</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/mila-common.css">
    <style>
        .login-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 80px);
            padding: 2rem 1rem;
        }

        .login-card {
            background: white;
            border-radius: 2rem;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.1);
            border: 1px solid #f1f5f9;
        }

        .login-card h2 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.4rem;
            text-align: center;
        }

        .login-card .subtitle {
            color: #64748b;
            font-size: 0.9rem;
            text-align: center;
            margin-bottom: 1.8rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.4rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.9rem 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 1rem;
            font-family: inherit;
            font-size: 0.95rem;
        }

        .form-group input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        .error-msg {
            background: #fee2e2;
            color: #b91c1c;
            padding: 0.75rem 1rem;
            border-radius: 1rem;
            font-size: 0.85rem;
            margin-bottom: 1rem;
            text-align: center;
        }

        .login-card .btn-primary {
            width: 100%;
            justify-content: center;
            margin-top: 0.5rem;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 1.2rem;
            color: #64748b;
            font-size: 0.9rem;
            text-decoration: none;
        }

        .back-link:hover {
            color: #2563eb;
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
            <a href="index.php" class="nav-link">Accueil</a>
            <a href="login.php" class="nav-link active">Connexion</a>
        </nav>
    </div>
</header>

<main class="login-wrapper">
    <form class="login-card" method="post" action="login.php">
        <h2>Connexion</h2>
        <p class="subtitle">Accédez à l'espace de gestion des employés</p>

        <?php if ($error): ?>
            <p class="error-msg"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <div class="form-group">
            <label for="username">Identifiant</label>
            <input type="text" id="username" name="username" placeholder="admin" required autocomplete="username">
        </div>
        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
        </div>

        <button type="submit" class="btn-primary">Se connecter</button>
        <a href="index.php" class="back-link">← Retour à l'accueil</a>
    </form>
</main>
</body>
</html>
