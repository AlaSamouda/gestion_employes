<?php
require_once 'auth.php';
requireLogin();
include_once 'connexion.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    exit('ID invalide');
}

$stmt = mysqli_prepare($con, 'SELECT fichier_contrat, nom, prenom FROM Employe WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$employe = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$employe || empty($employe['fichier_contrat'])) {
    http_response_code(404);
    exit('Contrat introuvable');
}

$filePath = __DIR__ . '/' . $employe['fichier_contrat'];
if (!is_file($filePath)) {
    http_response_code(404);
    exit('Fichier introuvable');
}

$downloadName = 'contrat_' . preg_replace('/[^a-z0-9_-]/i', '_', $employe['nom'] . '_' . $employe['prenom']) . '.pdf';
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $downloadName . '"');
header('Content-Length: ' . filesize($filePath));
readfile($filePath);
exit;
