<?php
// /PF10/ /PF70/ übersicht aller Versionen
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/version_repo.php';

$versionen = versionen_laden(db());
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
        <tr><th>Version</th><th>Datum</th><th>Status</th></tr>
        <?php foreach ($versionen as $version): ?>
        <tr>
            <td><?= htmlspecialchars($version['versionsnummer']) ?></td>
            <td><?= htmlspecialchars($version['datum']) ?></td>
            <td><?= htmlspecialchars($version['status']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>