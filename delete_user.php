<?php
header('Content-Type: application/json');
require_once 'auth.php';
if (!isLoggedIn()) {
    echo json_encode(['error' => 'unauthorized']);
    exit;
}
if (!isAdmin()) {
    echo json_encode(['error' => 'forbidden']);
    exit;
}
include_once 'connexion.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID manquant']);
    exit;
}

$id = (int) $data['id'];
$currentUserId = (int) ($_SESSION['user_id'] ?? 0);

if ($id === $currentUserId) {
    echo json_encode(['success' => false, 'message' => 'Vous ne pouvez pas supprimer votre propre compte']);
    exit;
}

$stmt = mysqli_prepare($con, 'SELECT id, role FROM Utilisateur WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    echo json_encode(['success' => false, 'message' => 'Utilisateur introuvable']);
    exit;
}

if ($user['role'] === 'admin') {
    echo json_encode(['success' => false, 'message' => 'Le compte administrateur principal ne peut pas être supprimé']);
    exit;
}

$stmt = mysqli_prepare($con, 'DELETE FROM Utilisateur WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($con)]);
}
mysqli_stmt_close($stmt);
