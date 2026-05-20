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
if (!isset($data['username'], $data['password'], $data['nom_complet'])) {
    echo json_encode(['success' => false, 'message' => 'Données incomplètes']);
    exit;
}

$username = trim($data['username']);
$password = $data['password'];
$nomComplet = trim($data['nom_complet']);

if ($username === '' || $password === '' || $nomComplet === '') {
    echo json_encode(['success' => false, 'message' => 'Tous les champs sont obligatoires']);
    exit;
}

if (strlen($username) < 3 || strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Identifiant (3 car. min.) ou mot de passe (6 car. min.) trop court']);
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$role = 'user';

$stmt = mysqli_prepare($con, 'INSERT INTO Utilisateur (username, password, nom_complet, role) VALUES (?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'ssss', $username, $hash, $nomComplet, $role);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'id' => mysqli_insert_id($con)]);
} else {
    $message = mysqli_errno($con) === 1062
        ? 'Cet identifiant existe déjà'
        : mysqli_error($con);
    echo json_encode(['success' => false, 'message' => $message]);
}
mysqli_stmt_close($stmt);
