<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=supervision;charset=utf8",
    "ethan",
    "btsciel2",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$parPage = 20; 
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$debut = ($page - 1) * $parPage;

$search = isset($_GET['search']) ? trim($_GET['search']) : '';


if ($search !== '') {
    $stmtTotal = $pdo->prepare("SELECT COUNT(*) FROM mesures WHERE salle LIKE :search");
    $stmtTotal->execute([':search' => "%$search%"]);
    $total = $stmtTotal->fetchColumn();
} else {
    $total = $pdo->query("SELECT COUNT(*) FROM mesures")->fetchColumn();
}

$pages = ceil($total / $parPage);

// Récupérer les mesures
if ($search !== '') {
    $stmt = $pdo->prepare("
        SELECT *
        FROM mesures
        WHERE salle LIKE :search
        ORDER BY date_mesure DESC
        LIMIT :debut, :limite
    ");
    $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
} else {
    $stmt = $pdo->prepare("
        SELECT *
        FROM mesures
        ORDER BY date_mesure DESC
        LIMIT :debut, :limite
    ");
}

$stmt->bindValue(':debut', $debut, PDO::PARAM_INT);
$stmt->bindValue(':limite', $parPage, PDO::PARAM_INT);
$stmt->execute();
$mesures = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Historique</title>
<link rel="stylesheet" href="supervision.css">
<meta http-equiv="refresh" content="60">
</head>

<body>

<a href="supervision.php" class="card-btn card-retour">
    <div class="card-text">Retour</div>
</a>

<h1>Historique des mesures</h1>

<form method="GET" style="margin-bottom:20px; text-align:center;">
    <input type="text" name="search" placeholder="Rechercher salle..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Rechercher</button>
</form>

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

  
    if ($temp > 30) {
        $tempClass = "temp-critique";
    } elseif ($temp > 26) {
        $tempClass = "temp-alerte";
    } else {
        $tempClass = "temp-ok";
    }
?>

    <tr class="<?= $tempClass ?>">
        <td><?= $m["id"] ?></td>
        <td><?= htmlspecialchars($m["salle"]) ?></td>
        <td><?= $m["temperature"] ?> °C</td>
        <td><?= $m["humidite"] ?> %</td>
        <td><?= $m["date_mesure"] ?></td>
    </tr>

<?php endforeach; ?>
</table>

<?php if ($pages > 1): ?>
<div class="pagination">
<?php
for ($i = 1; $i <= $pages; $i++):
    $link = "?page=$i";
    if ($search !== '') $link .= "&search=" . urlencode($search);
?>
    <a href="<?= $link ?>" class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
<?php endfor; ?>
</div>
<?php endif; ?>

</body>
</html>


