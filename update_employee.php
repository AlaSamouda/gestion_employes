<?php
header('Content-Type: application/json');
require_once 'auth.php';
if (!isLoggedIn()) {
    echo json_encode(['error' => 'unauthorized']);
    exit;
}
include_once 'connexion.php';
$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['id'], $data['nom'], $data['prenom'], $data['age'], $data['statut_contrat'])) {
    echo json_encode(['success' => false, 'message' => 'Données incomplètes']);
    exit;
}

$id = (int) $data['id'];
$nom = trim($data['nom']);
$prenom = trim($data['prenom']);
$age = (int) $data['age'];
$statutContrat = trim($data['statut_contrat']);
$statutsValides = ['sans_contrat', 'cdi', 'cdd', 'stage', 'interim'];

if ($id <= 0 || $nom === '' || $prenom === '' || !in_array($statutContrat, $statutsValides, true)) {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit;
}

$stmt = mysqli_prepare($con, 'UPDATE Employe SET nom = ?, prenom = ?, age = ?, statut_contrat = ? WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'ssisi', $nom, $prenom, $age, $statutContrat, $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($con)]);
}
mysqli_stmt_close($stmt);
