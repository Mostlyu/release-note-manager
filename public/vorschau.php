<?php
// /PF50/ Vorschau der Release-Note: nur öffentliche Punkte
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/version_repo.php';
require __DIR__ . '/../src/punkt_repo.php';
require __DIR__ . '/../src/release_note.php';
require __DIR__ . '/../src/protokoll_repo.php';
require __DIR__ . '/../src/publisher.php';

$pdo = db();
$version = version_finden($pdo, (int) ($_GET['id'] ?? 0));

if ($version === null) {
    http_response_code(404);
    exit('Version nicht gefunden');
}

$punkte = punkte_oeffentlich_laden($pdo, (int) $version['id']);
$releaseNote = release_note_text($punkte);
$fehler = '';

// /PF70/ Freigabe: Entwurf -> freigegeben
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (count($punkte) === 0) {
            $fehler = 'Ohne öffentliche Punkte kann die Version nicht freigegeben werden.';
        } elseif (mb_strlen(discord_text($version, $releaseNote)) > 2000) {
            $fehler = 'Die Release-Note ist zu lang für Discord (max. 2000 Zeichen). Bitte Punkte kürzen.';
        } elseif (version_status_setzen($pdo, (int) $version['id'], 'Entwurf', 'freigegeben')) {
            // /PF80/ direkt nach der Freigabe veroeffentlichen
            $veroeffentlichungsFehler = version_veroeffentlichen($pdo, $version);
            if ($veroeffentlichungsFehler === '') {   // Erfolg?
                header('Location: version.php?id=' . $version['id']);
                exit;
            }
            // /PQ60/ Fehler anzeigen, Status bleibt 'freigegeben' (/PF100/ folgt in AP12)
            $fehler = 'Veröffentlichung fehlgeschlagen: ' . $veroeffentlichungsFehler;
            $version['status'] = 'freigegeben';
        } else {
            $fehler = 'Die Version ist nicht mehr im Entwurf.';
        }
    }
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
    <pre><?= htmlspecialchars($releaseNote) ?></pre>
        <?php if ($fehler !== ''): ?>
            <p class="fehler"><?= htmlspecialchars($fehler) ?></p>
            <?php if ($version['status'] === 'freigegeben'): ?>
                <p><a href="protokoll.php?id=<?= (int) $version['id'] ?>">Zum Protokoll – dort „Erneut senden“</a></p>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($version['status'] === 'Entwurf'): ?>
            <form method="post">
                <button type="submit">Freigeben</button>
            </form>
        <?php endif; ?>
</body>
</html>