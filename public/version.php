<?php
// /PF20/ eine version mit ihren Änderungspunkten
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/version_repo.php';
require __DIR__ . '/../src/punkt_repo.php';

$pdo = db();
$version = version_finden($pdo, (int) ($_GET['id'] ?? 0));

// unbekannte id: Fehlermeldung statt leerer Seite
if ($version === null) {
    http_response_code(404);
    exit('Version nicht gefunden');
}

$punkte = punkte_laden($pdo, (int) $version['id']);

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Version <?= htmlspecialchars($version['versionsnummer'])  ?></title>
</head>
<body>
    <p><a href="index.php">Zurück zur Übersicht</a></p>
    <h1>Version <?= htmlspecialchars($version['versionsnummer']) ?></h1>
    <p>Status: <?= htmlspecialchars($version['status'])  ?></p>
    <h2>Änderungspunkte</h2>
    <table>
        <tr><th>Text</th><th>Kategorie</th><th>Sichtbarkeit</th></tr>
        <?php foreach ($punkte as $punkt): ?>
        <tr>
            <td><?= htmlspecialchars($punkt['text']) ?></td>
            <td><?= htmlspecialchars($punkt['kategorie']) ?></td>
            <td><?= htmlspecialchars($punkt['sichtbarkeit']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>