<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=supervision;charset=utf8",
    "ethan",
    "1234",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$parPage = 25;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$debut = ($page - 1) * $parPage;

$total = $pdo->query("SELECT COUNT(*) FROM mesures")->fetchColumn();
$pages = ceil($total / $parPage);

$stmt = $pdo->prepare("
    SELECT *
    FROM mesures
    ORDER BY date_mesure DESC
    LIMIT :debut, :limite
");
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
</head>

<body>

<a href="supervision.php" class="card-btn card-retour">
    
    <div class="card-text">Retour</div>
</a>

<h1>Historique des mesures</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Salle</th>
        <th>Température</th>
        <th>Humidité</th>
        <th>Date</th>
    </tr>

<?php foreach ($mesures as $m): ?>
    <tr>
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
<?php for ($i = 1; $i <= $pages; $i++): ?>
    <a href="?page=<?= $i ?>" class="<?= ($i == $page) ? 'active' : '' ?>">
        <?= $i ?>
    </a>
<?php endfor; ?>
</div>
<?php endif; ?>

</body>
</html>


