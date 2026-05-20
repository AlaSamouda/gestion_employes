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

$query = 'SELECT id, username, nom_complet, role, created_at FROM Utilisateur ORDER BY id DESC';
$result = mysqli_query($con, $query);
$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}
echo json_encode($users);
