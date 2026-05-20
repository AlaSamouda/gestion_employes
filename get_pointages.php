<?php
header('Content-Type: application/json');
require_once 'auth.php';
if (!isLoggedIn()) {
    echo json_encode(['error' => 'unauthorized']);
    exit;
}
include_once 'connexion.php';

$dateFilter = isset($_GET['date']) ? trim($_GET['date']) : '';

$sql = 'SELECT p.id, p.employe_id, p.date_jour, p.heure_arrivee, p.heure_depart, p.statut, p.remarque,
               e.nom, e.prenom
        FROM Pointage p
        INNER JOIN Employe e ON e.id = p.employe_id';

if ($dateFilter !== '') {
    $stmt = mysqli_prepare($con, $sql . ' WHERE p.date_jour = ? ORDER BY p.date_jour DESC, e.nom ASC');
    mysqli_stmt_bind_param($stmt, 's', $dateFilter);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
} else {
    $result = mysqli_query($con, $sql . ' ORDER BY p.date_jour DESC, e.nom ASC');
}

$pointages = [];
while ($row = mysqli_fetch_assoc($result)) {
    $pointages[] = $row;
}
echo json_encode($pointages);
