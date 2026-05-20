<?php
header('Content-Type: application/json');
require_once 'auth.php';
if (!isLoggedIn()) {
    echo json_encode(['error' => 'unauthorized']);
    exit;
}
include_once 'connexion.php';
$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['nom'], $data['prenom'], $data['age'])) {
    echo json_encode(['success' => false, 'message' => 'Données incomplètes']);
    exit;
}

$nom = trim($data['nom']);
$prenom = trim($data['prenom']);
$age = (int) $data['age'];
$statutContrat = isset($data['statut_contrat']) ? trim($data['statut_contrat']) : 'sans_contrat';
$statutsValides = ['sans_contrat', 'cdi', 'cdd', 'stage', 'interim'];

if ($nom === '' || $prenom === '' || !in_array($statutContrat, $statutsValides, true)) {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit;
}

$stmt = mysqli_prepare($con, 'INSERT INTO Employe (nom, prenom, age, statut_contrat) VALUES (?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'ssis', $nom, $prenom, $age, $statutContrat);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'id' => mysqli_insert_id($con)]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($con)]);
}
mysqli_stmt_close($stmt);
