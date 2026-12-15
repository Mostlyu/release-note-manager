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

// /PF20/ /PF30/ Formular abgeschickt: neuen Änderungspunkt speichern
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    punkt_anlegen($pdo, (int) $version['id'], $_POST['text'], $_POST['kategorie'], $_POST['sichtbarkeit']);
    header('Location: version.php?id=' . $version['id']);
    exit;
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
        <h2>Neuer Änderungspunkt</h2>
    <form method="post">
        <p><label>Text<br><textarea name="text" rows="3" cols="60" required></textarea></label></p>
        <p><label>Kategorie
            <select name="kategorie">
                <option value="Neu">Neu</option>
                <option value="Verbessert">Verbessert</option>
            </select></label></p>
        <p>Sichtbarkeit:
            <label><input type="radio" name="sichtbarkeit" value="intern" checked> intern</label>
            <label><input type="radio" name="sichtbarkeit" value="oeffentlich"> öffentlich</label></p>
        <button type="submit">Hinzufügen</button>
    </form>
</body>
</html>