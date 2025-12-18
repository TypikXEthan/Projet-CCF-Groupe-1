<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=supervision;charset=utf8",
    "ethan",
    "btsciel2",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

// Récupération de toutes les mesures
$stmt = $pdo->query("SELECT * FROM mesures ORDER BY date_mesure ASC");
$mesures = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Nom du fichier CSV
$filename = "mesures_supervision_" . date("Y-m-d_H-i-s") . ".csv";

// En-têtes pour téléchargement
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// Ouvrir le flux de sortie
$output = fopen('php://output', 'w');

// Écrire l'en-tête CSV
fputcsv($output, ['ID', 'Salle', 'Température', 'Humidité', 'Date']);

// Écrire les données
foreach ($mesures as $m) {
    fputcsv($output, [$m['id'], $m['salle'], $m['temperature'], $m['humidite'], $m['date_mesure']]);
}

fclose($output);
exit;
?>


