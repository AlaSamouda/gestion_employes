<?php
header('Content-Type: application/json');
require_once 'auth.php';
if (!isLoggedIn()) {
    echo json_encode(['error' => 'unauthorized']);
    exit;
}
include_once 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$employeId = isset($_POST['employe_id']) ? (int) $_POST['employe_id'] : 0;
if ($employeId <= 0 || !isset($_FILES['contrat']) || $_FILES['contrat']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'Fichier ou employé invalide']);
    exit;
}

$file = $_FILES['contrat'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if ($ext !== 'pdf' || $mime !== 'application/pdf') {
    echo json_encode(['success' => false, 'message' => 'Seuls les fichiers PDF sont acceptés']);
    exit;
}

if ($file['size'] > 5 * 1024 * 1024) {
    echo json_encode(['success' => false, 'message' => 'Fichier trop volumineux (max 5 Mo)']);
    exit;
}

$stmt = mysqli_prepare($con, 'SELECT id, fichier_contrat FROM Employe WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $employeId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$employe = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$employe) {
    echo json_encode(['success' => false, 'message' => 'Employé introuvable']);
    exit;
}

$uploadDir = __DIR__ . '/uploads/contrats/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$fileName = 'contrat_' . $employeId . '_' . time() . '.pdf';
$destPath = $uploadDir . $fileName;
$relativePath = 'uploads/contrats/' . $fileName;

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    echo json_encode(['success' => false, 'message' => 'Échec de l\'enregistrement du fichier']);
    exit;
}

if (!empty($employe['fichier_contrat'])) {
    $oldFile = __DIR__ . '/' . $employe['fichier_contrat'];
    if (is_file($oldFile)) {
        unlink($oldFile);
    }
}

$stmt = mysqli_prepare($con, 'UPDATE Employe SET fichier_contrat = ? WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'si', $relativePath, $employeId);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'fichier_contrat' => $relativePath]);
} else {
    unlink($destPath);
    echo json_encode(['success' => false, 'message' => mysqli_error($con)]);
}
mysqli_stmt_close($stmt);
