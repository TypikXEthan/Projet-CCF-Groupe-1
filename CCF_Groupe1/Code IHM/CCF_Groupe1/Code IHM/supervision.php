<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=supervision;charset=utf8",
    "ethan",
    "1234",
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
    LIMIT 50
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Supervision</title>
<link rel="stylesheet" href="supervision.css">
</head>

<body>

<a href="historique.php" class="card-btn card-historique">
    <div class="card-icon"></div>
    <div class="card-text">Historique</div>
</a>

<h1>Supervision environnementale</h1>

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
    } elseif ($temp <25.9) {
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

</body>
</html>


