<?php
header('Content-Type: application/json');
require_once 'auth.php';
if (!isLoggedIn()) {
    echo json_encode(['error' => 'unauthorized']);
    exit;
}
include_once 'connexion.php';
$query = "SELECT id, nom, prenom, age, statut_contrat, fichier_contrat FROM Employe ORDER BY id DESC";
$result = mysqli_query($con, $query);
$employees = [];
while($row = mysqli_fetch_assoc($result)) $employees[] = $row;
echo json_encode($employees);
?>