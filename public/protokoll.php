<?php
// /PF90/ /PF100/ Veroeffentlichungsprotokoll
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/version_repo.php';
require __DIR__ . '/../src/punkt_repo.php';
require __DIR__ . '/../src/release_note.php';
require __DIR__ . '/../src/protokoll_repo.php';
require __DIR__ . '/../src/publisher.php';

$pdo = db();
$eintraege = protokoll_laden($pdo);
$fehler = '';

// /PF100/ Erneut senden: nur fuer Versionen, die freigegeben, aber noch nicht veroeffentlicht sind
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $version = version_finden($pdo, (int) ($_POST['version_id'] ?? 0));

    if ($version === null || $version['status'] !== 'freigegeben') {
        $fehler = 'Diese Version kann nicht erneut gesendet werden.';
    } else {
        $sendeFehler = version_veroeffentlichen($pdo, $version);
        if ($sendeFehler === '') {
            header('Location: protokoll.php');
            exit;
        }
        $fehler = 'Erneut senden fehlgeschlagen: ' . $sendeFehler;
    }
}

// erst nach dem POST laden, damit ein neuer Versuch sofort sichtbar ist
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
    <?php if ($fehler !== ''): ?>
        <p class="fehler"><?= htmlspecialchars($fehler) ?></p>
    <?php endif; ?>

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
            <td>
                <?php if ($eintrag['ergebnis'] === 'fehlgeschlagen' && $eintrag['status'] === 'freigegeben'): ?>
                <form method="post">
                    <input type="hidden" name="version_id" value="<?= (int) $eintrag['version_id'] ?>">
                    <button type="submit">Erneut senden</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</body>
</html>