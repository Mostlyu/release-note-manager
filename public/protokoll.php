<?php
// /PF90/ /PF100/ Veroeffentlichungsprotokoll
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/protokoll_repo.php';

$pdo = db();
$eintraege = protokoll_laden($pdo);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Veröffentlichungsprotokoll</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p><a href="index.php">Zurück zur Übersicht</a></p>
    <h1>Veröffentlichungsprotokoll</h1>

    <?php if (count($eintraege) === 0): ?>
        <p>Noch keine Veröffentlichungen.</p>
    <?php else: ?>
    <table>
        <tr><th>Version</th><th>Kanal</th><th>Zeitpunkt</th><th>Ergebnis</th><th>Fehlermeldung</th></tr>
        <?php foreach ($eintraege as $eintrag): ?>
        <tr>
            <td><?= htmlspecialchars($eintrag['versionsnummer']) ?></td>
            <td><?= htmlspecialchars($eintrag['kanal'] === 'directus' ? 'Directus' : 'Discord') ?></td>
            <td><?= date('d.m.Y H:i', strtotime($eintrag['zeitpunkt'])) ?></td>
            <td><?= htmlspecialchars($eintrag['ergebnis']) ?></td>
            <td><?= htmlspecialchars($eintrag['fehlermeldung'] ?? '') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</body>
</html>