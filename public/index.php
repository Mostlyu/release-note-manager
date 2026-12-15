<?php
// /PF10/ /PF70/ übersicht aller Versionen
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/version_repo.php';

$pdo = db();

// /PF10/ Formular wurde abgeschickt: neue Version speichern
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    version_anlegen($pdo, $_POST['versionsnummer'], $_POST['datum']);
    header('Location: index.php');
    exit;
}

$versionen = versionen_laden($pdo);


?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Versionen</title>
</head>
<body>
    <h1>Versionen</h1>
    <table>
        <tr><th>Version</th><th>Datum</th><th>Status</th><th></th></tr>
        <?php foreach ($versionen as $version): ?>
        <tr>
            <td><?= htmlspecialchars($version['versionsnummer']) ?></td>
            <td><?= htmlspecialchars($version['datum']) ?></td>
            <td><?= htmlspecialchars($version['status']) ?></td>
            <td><a href="version.php?id=<?=  (int) $version['id'] ?>">Öffnen</a></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>Neue Version</h2>
        <form method="post">
            <label>Version <input type="text" name="versionsnummer" required></label>
            <label>Datum <input type="date" name="datum" required></label>
            <button type="submit">Neue Version anlegen</button>
        </form>
</body>
</html>