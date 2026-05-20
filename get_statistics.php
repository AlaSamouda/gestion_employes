<?php
header('Content-Type: application/json');
require_once 'auth.php';
if (!isLoggedIn()) {
    echo json_encode(['error' => 'unauthorized']);
    exit;
}
include_once 'connexion.php';

function pct(int $part, int $total): float
{
    return $total > 0 ? round(($part / $total) * 100, 1) : 0;
}

// --- Employés / contrats ---
$empQuery = "SELECT
    COUNT(*) AS total,
    SUM(CASE WHEN statut_contrat = 'sans_contrat' THEN 1 ELSE 0 END) AS sans_contrat,
    SUM(CASE WHEN statut_contrat != 'sans_contrat' THEN 1 ELSE 0 END) AS avec_contrat,
    SUM(CASE WHEN fichier_contrat IS NOT NULL AND fichier_contrat != '' THEN 1 ELSE 0 END) AS avec_pdf,
    SUM(CASE WHEN fichier_contrat IS NULL OR fichier_contrat = '' THEN 1 ELSE 0 END) AS sans_pdf
FROM Employe";
$empResult = mysqli_query($con, $empQuery);
$emp = mysqli_fetch_assoc($empResult);
$totalEmp = (int) $emp['total'];

$statutQuery = "SELECT statut_contrat, COUNT(*) AS nb FROM Employe GROUP BY statut_contrat";
$statutResult = mysqli_query($con, $statutQuery);
$parStatutContrat = [];
while ($row = mysqli_fetch_assoc($statutResult)) {
    $parStatutContrat[$row['statut_contrat']] = (int) $row['nb'];
}

// --- Pointages (global) ---
$ptQuery = "SELECT statut, COUNT(*) AS nb FROM Pointage GROUP BY statut";
$ptResult = mysqli_query($con, $ptQuery);
$pointages = ['present' => 0, 'absent' => 0, 'retard' => 0];
$totalPt = 0;
while ($row = mysqli_fetch_assoc($ptResult)) {
    $pointages[$row['statut']] = (int) $row['nb'];
    $totalPt += (int) $row['nb'];
}

// --- Pointages (mois en cours) ---
$ptMoisQuery = "SELECT statut, COUNT(*) AS nb FROM Pointage
    WHERE YEAR(date_jour) = YEAR(CURDATE()) AND MONTH(date_jour) = MONTH(CURDATE())
    GROUP BY statut";
$ptMoisResult = mysqli_query($con, $ptMoisQuery);
$pointagesMois = ['present' => 0, 'absent' => 0, 'retard' => 0];
$totalPtMois = 0;
while ($row = mysqli_fetch_assoc($ptMoisResult)) {
    $pointagesMois[$row['statut']] = (int) $row['nb'];
    $totalPtMois += (int) $row['nb'];
}

// --- Pointages (semaine en cours) ---
$ptSemQuery = "SELECT statut, COUNT(*) AS nb FROM Pointage
    WHERE date_jour >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
      AND date_jour <= DATE_ADD(DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY), INTERVAL 6 DAY)
    GROUP BY statut";
$ptSemResult = mysqli_query($con, $ptSemQuery);
$pointagesSemaine = ['present' => 0, 'absent' => 0, 'retard' => 0];
$totalPtSemaine = 0;
while ($row = mysqli_fetch_assoc($ptSemResult)) {
    $pointagesSemaine[$row['statut']] = (int) $row['nb'];
    $totalPtSemaine += (int) $row['nb'];
}

$avecContrat = (int) $emp['avec_contrat'];
$sansContrat = (int) $emp['sans_contrat'];
$avecPdf = (int) $emp['avec_pdf'];
$sansPdf = (int) $emp['sans_pdf'];

echo json_encode([
    'employes' => [
        'total' => $totalEmp,
        'avec_contrat' => $avecContrat,
        'sans_contrat' => $sansContrat,
        'pourcent_avec_contrat' => pct($avecContrat, $totalEmp),
        'pourcent_sans_contrat' => pct($sansContrat, $totalEmp),
        'avec_pdf' => $avecPdf,
        'sans_pdf' => $sansPdf,
        'pourcent_avec_pdf' => pct($avecPdf, $totalEmp),
        'pourcent_sans_pdf' => pct($sansPdf, $totalEmp),
        'par_statut' => $parStatutContrat,
    ],
    'pointages' => [
        'total' => $totalPt,
        'present' => $pointages['present'],
        'absent' => $pointages['absent'],
        'retard' => $pointages['retard'],
        'pourcent_present' => pct($pointages['present'], $totalPt),
        'pourcent_absent' => pct($pointages['absent'], $totalPt),
        'pourcent_retard' => pct($pointages['retard'], $totalPt),
        'taux_presence' => pct($pointages['present'], $totalPt),
    ],
    'pointages_mois' => [
        'total' => $totalPtMois,
        'present' => $pointagesMois['present'],
        'absent' => $pointagesMois['absent'],
        'retard' => $pointagesMois['retard'],
        'pourcent_present' => pct($pointagesMois['present'], $totalPtMois),
        'pourcent_absent' => pct($pointagesMois['absent'], $totalPtMois),
        'pourcent_retard' => pct($pointagesMois['retard'], $totalPtMois),
    ],
    'pointages_semaine' => [
        'total' => $totalPtSemaine,
        'present' => $pointagesSemaine['present'],
        'absent' => $pointagesSemaine['absent'],
        'retard' => $pointagesSemaine['retard'],
        'pourcent_present' => pct($pointagesSemaine['present'], $totalPtSemaine),
        'pourcent_absent' => pct($pointagesSemaine['absent'], $totalPtSemaine),
        'pourcent_retard' => pct($pointagesSemaine['retard'], $totalPtSemaine),
    ],
]);
