<?php
header('Content-Type: application/json');
require_once 'auth.php';
if (!isLoggedIn()) {
    echo json_encode(['error' => 'unauthorized']);
    exit;
}
include_once 'connexion.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID manquant']);
    exit;
}

$id = (int) $data['id'];

$stmt = mysqli_prepare($con, 'SELECT fichier_contrat FROM Employe WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$employe = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$employe) {
    echo json_encode(['success' => false, 'message' => 'Employé introuvable']);
    exit;
}

if (empty($employe['fichier_contrat'])) {
    echo json_encode(['success' => false, 'message' => 'Aucun contrat à supprimer']);
    exit;
}

$filePath = __DIR__ . '/' . $employe['fichier_contrat'];
if (is_file($filePath)) {
    unlink($filePath);
}

$stmt = mysqli_prepare($con, 'UPDATE Employe SET fichier_contrat = NULL WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($con)]);
}
mysqli_stmt_close($stmt);
