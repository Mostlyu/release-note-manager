<?php
// /PF50/ Vorschau der Release-Note: nur öffentliche Punkte
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/version_repo.php';
require __DIR__ . '/../src/punkt_repo.php';

$pdo = db();
$version = version_finden($pdo, (int) ($_GET['id'] ?? 0));

if ($version === null) {
    http_response_code(404);
    exit('Version nicht gefunden');
}

$punkte = punkte_oeffentlich_laden($pdo, (int) $version['id']);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Vorschau <?= htmlspecialchars($version['versionsnummer']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p><a href="version.php?id=<?= (int) $version['id'] ?>">Zurück</a></p>
    <h1>Vorschau Version <?= htmlspecialchars($version['versionsnummer']) ?></h1>
    <p>Interne Punkte werden nicht veröffentlicht.</p>
    <ul>
        <?php foreach ($punkte as $punkt): ?>
        <li><?= htmlspecialchars($punkt['kategorie']) ?>: <?= htmlspecialchars($punkt['text']) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>