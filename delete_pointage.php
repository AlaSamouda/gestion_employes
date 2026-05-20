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
$stmt = mysqli_prepare($con, 'DELETE FROM Pointage WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($con)]);
}
mysqli_stmt_close($stmt);
