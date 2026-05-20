<?php
header('Content-Type: application/json');
require_once 'auth.php';
if (!isLoggedIn()) {
    echo json_encode(['error' => 'unauthorized']);
    exit;
}
include_once 'connexion.php';
$data = json_decode(file_get_contents('php://input'), true);
if(!isset($data['id'])) {
    echo json_encode(['success'=>false, 'message'=>'ID manquant']); exit;
}
$id = (int)$data['id'];
$sql = "DELETE FROM Employe WHERE id=$id";
if(mysqli_query($con, $sql)) echo json_encode(['success'=>true]);
else echo json_encode(['success'=>false, 'message'=>mysqli_error($con)]);
?>