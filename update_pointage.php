<?php
header('Content-Type: application/json');
require_once 'auth.php';
if (!isLoggedIn()) {
    echo json_encode(['error' => 'unauthorized']);
    exit;
}
include_once 'connexion.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['id'], $data['employe_id'], $data['date_jour'], $data['statut'])) {
    echo json_encode(['success' => false, 'message' => 'Données incomplètes']);
    exit;
}

$id = (int) $data['id'];
$employeId = (int) $data['employe_id'];
$dateJour = trim($data['date_jour']);
$statut = trim($data['statut']);
$heureArrivee = !empty($data['heure_arrivee']) ? trim($data['heure_arrivee']) : null;
$heureDepart = !empty($data['heure_depart']) ? trim($data['heure_depart']) : null;
$remarque = isset($data['remarque']) ? trim($data['remarque']) : null;

$statutsValides = ['present', 'absent', 'retard'];
if ($id <= 0 || $employeId <= 0 || $dateJour === '' || !in_array($statut, $statutsValides, true)) {
    echo json_encode(['success' => false, 'message' => 'Valeurs invalides']);
    exit;
}

$stmt = mysqli_prepare(
    $con,
    'UPDATE Pointage SET employe_id = ?, date_jour = ?, heure_arrivee = ?, heure_depart = ?, statut = ?, remarque = ?
     WHERE id = ?'
);
mysqli_stmt_bind_param($stmt, 'isssssi', $employeId, $dateJour, $heureArrivee, $heureDepart, $statut, $remarque, $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true]);
} else {
    $message = mysqli_errno($con) === 1062
        ? 'Un pointage existe déjà pour cet employé à cette date'
        : mysqli_error($con);
    echo json_encode(['success' => false, 'message' => $message]);
}
mysqli_stmt_close($stmt);
