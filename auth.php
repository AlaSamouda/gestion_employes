<?php
session_start();

function isLoggedIn(): bool
{
    return !empty($_SESSION['logged_in']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function redirectIfLoggedIn(): void
{
    if (isLoggedIn()) {
        header('Location: gestion.php');
        exit;
    }
}

function isAdmin(): bool
{
    return ($_SESSION['role'] ?? '') === 'admin';
}

function requireAdmin(): void
{
    requireLogin();
    if (!isAdmin()) {
        header('Location: gestion.php');
        exit;
    }
}

function authenticateUser(mysqli $con, string $username, string $password): ?array
{
    $stmt = mysqli_prepare($con, 'SELECT id, username, password, nom_complet, role FROM Utilisateur WHERE username = ? LIMIT 1');
    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$user || !password_verify($password, $user['password'])) {
        return null;
    }

    unset($user['password']);
    return $user;
}
