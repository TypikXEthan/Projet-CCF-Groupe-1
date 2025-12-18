<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=supervision;charset=utf8",
    "ethan",
    "btsciel2",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

if (isset($_GET["action"]) && $_GET["action"] === "insert") {

    $salle = $_POST["salle"] ?? null;
    $temp  = $_POST["temperature"] ?? null;
    $hum   = $_POST["humidite"] ?? null;

    if ($salle === null || $temp === null || $hum === null) {
        http_response_code(400);
        echo "Données manquantes";
        exit;
    }

    $stmt = $pdo->prepare(
        "INSERT INTO mesures (salle, temperature, humidite, date_mesure)
         VALUES (?, ?, ?, NOW())"
    );
    $stmt->execute([$salle, $temp, $hum]);

    echo "OK";
    exit;
}

$mesures = $pdo->query("
    SELECT *
    FROM mesures
    ORDER BY date_mesure DESC
    LIMIT 15
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Supervision</title>
<link rel="stylesheet" href="supervision.css">

<meta http-equiv="refresh" content="15">
</head>

<body>

<a href="historique.php" class="card-btn card-historique">
    <div class="card-text">Historique</div>
</a>

<h1>Supervision</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Salle</th>
        <th>Température</th>
        <th>Humidité</th>
        <th>Date</th>
    </tr>

<?php foreach ($mesures as $m): 
    $temp = floatval($m["temperature"]);
    $class = "";

    if ($temp > 30) {
        $class = "temp-critique";
    } elseif ($temp > 26) {
        $class = "temp-alerte";
    } else {
        $class = "temp-ok";
    }
?>
    <tr class="<?= $class ?>">
        <td><?= $m["id"] ?></td>
        <td><?= htmlspecialchars($m["salle"]) ?></td>
        <td><?= $m["temperature"] ?> °C</td>
        <td><?= $m["humidite"] ?> %</td>
        <td><?= $m["date_mesure"] ?></td>
    </tr>
<?php endforeach; ?>
</table>


<div style="text-align: center; margin-top: 30px;">
    <a href="export_csv.php" class="card-btn card-retour" style="width: 200px; height: 60px; line-height: 60px; font-size: 18px;">
        Télécharger CSV
    </a>
</div>

</body>
</html>



