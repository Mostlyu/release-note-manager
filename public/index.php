<?php
// /PF10/ /PF70/ übersicht aller Versionen
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/version_repo.php';

$pdo = db();

$fehler = '';

// /PF10/ Formular wurde abgeschickt: Eingaben pruefen, dann speichern
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $versionsnummer = trim($_POST['versionsnummer'] ?? '');
    $datum = $_POST['datum'] ?? '';
    $d = DateTime::createFromFormat('Y-m-d', $datum);

    if ($versionsnummer === '') {
        $fehler = 'Bitte eine Versionsnummer eingeben.';
    } elseif ($d === false || $d->format('Y-m-d') !== $datum) {
        $fehler = 'Bitte ein gültiges Datum eingeben.';
    } elseif (!preg_match('/^\d+\.\d+\.\d+$/', $versionsnummer)) {
        $fehler = 'Die Versionsnummer muss das Format 4.5.0 haben.';
    } else {
        try {
            $id = version_anlegen($pdo, $versionsnummer, $datum);
            header('Location: version.php?id=' . $id);
            exit;
        } catch (PDOException $e) {
            // 1062 = doppelter Eintrag (UNIQUE)
            if ($e->errorInfo[1] === 1062) {
                $fehler = 'Diese Versionsnummer gibt es schon.';
            } else {
                throw $e;
            }
        }
    }
}

$versionen = versionen_laden($pdo);
// /PQ10/ nur die neuesten 5 Versionen zeigen, mit ?alle=1 alle
$anzahl = count($versionen);
$alle = isset($_GET['alle']);
if (!$alle) {
    $versionen = array_slice($versionen, 0, 5);
}

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Versionen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Versionen</h1>
    <p><a href="protokoll.php">Veröffentlichungsprotokoll</a></p>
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
    <?php if ($anzahl > 5): ?>
        <p class="rechts">
            <?php if ($alle): ?>
                <a href="index.php">Weniger anzeigen</a>
            <?php else: ?>
                <a href="index.php?alle=1">Alle <?= $anzahl ?> Versionen anzeigen</a>
            <?php endif; ?>
        </p>
    <?php endif; ?>
    <h2>Neue Version</h2>
    <?php if ($fehler !== ''): ?>
        <p class="fehler"><?= htmlspecialchars($fehler) ?></p>
    <?php endif; ?>
        <form method="post">
            <label>Version <input type="text" name="versionsnummer" value="<?= htmlspecialchars($_POST['versionsnummer'] ?? '') ?>" required></label>
            <label>Datum <input type="date" name="datum" value="<?= htmlspecialchars($_POST['datum'] ?? date('Y-m-d')) ?>" required></label>
            <button type="submit">Neue Version anlegen</button>
        </form>
</body>
</html>