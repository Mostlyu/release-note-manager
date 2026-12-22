<?php
// /PF20/ eine version mit ihren Änderungspunkten
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/version_repo.php';
require __DIR__ . '/../src/punkt_repo.php';

$pdo = db();
$version = version_finden($pdo, (int) ($_GET['id'] ?? 0));

// unbekannte id: fehlermeldung statt leerer Seite
if ($version === null) {
    http_response_code(404);
    exit('Version nicht gefunden');
}

// /PF40/ änderungspunkte dürfen nur im Entwurf geändert werden
$istEntwurf = $version['status'] === 'Entwurf';

// /PF20/ /PF40/ Formular abgeschickt: anlegen oder löschen
$fehler = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$istEntwurf) {
        http_response_code(403);
        exit('Diese Version ist nicht mehr im Entwurf und kann nicht geändert werden.');
    }
    $aktion = $_POST['aktion'] ?? '';
    $text = trim($_POST['text'] ?? '');
    $kategorie = $_POST['kategorie'] ?? '';
    $sichtbarkeit = $_POST['sichtbarkeit'] ?? '';

    // /PF20/ /PF30/ Eingaben pruefen (nur beim Anlegen und Aendern)
    if ($aktion === 'anlegen' || $aktion === 'aendern') {
        if ($text === '') {
            $fehler = 'Bitte einen Text eingeben.';
        } elseif (mb_strlen($text) > 500) {
            $fehler = 'Der Text darf höchstens 500 Zeichen lang sein.';
        } elseif (!in_array($kategorie, ['Neu', 'Verbessert'], true)) {
            $fehler = 'Bitte eine gültige Kategorie auswählen.';
        } elseif (!in_array($sichtbarkeit, ['oeffentlich', 'intern'], true)) {
            $fehler = 'Bitte eine gültige Sichtbarkeit auswählen.';
        }
    }

    // nur ohne Fehler speichern und weiterleiten
    if ($fehler === '') {
        if ($aktion === 'anlegen') {
            punkt_anlegen($pdo, (int) $version['id'], $text, $kategorie, $sichtbarkeit);
        }
        if ($aktion === 'loeschen') {
            punkt_loeschen($pdo, (int) $_POST['punkt_id'], (int) $version['id']);
        }
        if ($aktion === 'aendern') {
            punkt_aendern($pdo, (int) $_POST['punkt_id'], $text, $kategorie, $sichtbarkeit, (int) $version['id']);
        }
        header('Location: version.php?id=' . $version['id']);
        exit;
    }
}

$punkte = punkte_laden($pdo, (int) $version['id']);

// /PF40/ punkt zum Bearbeiten auswählen
$bearbeiten = null;
foreach ($punkte as $punkt) {
    if ($punkt['id'] === (int) ($_GET['bearbeiten'] ?? 0)) {
        $bearbeiten = $punkt;
    }
}

// /PF30/ Punkte nach Sichtbarkeit zählen
$anzahlOeffentlich = 0;
$anzahlIntern = 0;
foreach ($punkte as $punkt) {
    if ($punkt['sichtbarkeit'] === 'oeffentlich') {
        $anzahlOeffentlich++;
    } else {
        $anzahlIntern++;
    }
}

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Version <?= htmlspecialchars($version['versionsnummer'])  ?></title>
    <link rel="stylesheet" href="style.css">
</head>
    <body>
        <p><a href="index.php">Zurück zur Übersicht</a></p>
        <p><a href="vorschau.php?id=<?= (int) $version['id'] ?>">Vorschau</a></p>
        <h1>Version <?= htmlspecialchars($version['versionsnummer']) ?></h1>
        <p>Status: <?= htmlspecialchars($version['status'])  ?></p>
        <h2>Änderungspunkte</h2>
        <table>
            <tr>
                <th>Text</th><th>Kategorie</th><th>Sichtbarkeit</th><?php if ($istEntwurf): ?><th></th><th></th><?php endif; ?></tr>
            <?php foreach ($punkte as $punkt): ?>
            <tr class="<?= $punkt['sichtbarkeit'] === 'intern' ? 'intern' : 'oeffentlich' ?>">
                <td><?= htmlspecialchars($punkt['text']) ?></td>
                <td><?= htmlspecialchars($punkt['kategorie']) ?></td>
                <td><?= $punkt['sichtbarkeit'] === 'oeffentlich' ? 'Öffentlich' : 'Intern' ?></td>
                <?php if ($istEntwurf): ?>
                <td>
                    <form method="post" onsubmit="return confirm('Punkt wirklich löschen?')">
                        <input type="hidden" name="aktion" value="loeschen">
                        <input type="hidden" name="punkt_id" value="<?= (int) $punkt['id'] ?>">
                        <button type="submit">Löschen</button>
                    </form>
                </td>
                <td>
                    <a href="version.php?id=<?= (int) $version['id'] ?>&bearbeiten=<?= (int) $punkt['id'] ?>">Bearbeiten</a>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </table>
            <p><?= $anzahlOeffentlich ?> öffentliche, <?= $anzahlIntern ?> interne Punkte.
                Interne Punkte werden nicht veröffentlicht.</p>
        <?php if ($istEntwurf): ?>
            <h2><?= $bearbeiten ? 'Änderungspunkt bearbeiten' : 'Neuer Änderungspunkt' ?></h2>
                     <?php if ($fehler !== ''): ?>
             <p class="fehler"><?= htmlspecialchars($fehler) ?></p>
         <?php endif; ?>
        <form method="post">
            <?php if ($bearbeiten): ?>
                <input type="hidden" name="aktion" value="aendern">
                <input type="hidden" name="punkt_id" value="<?= (int) $bearbeiten['id'] ?>">
            <?php else: ?>
                <input type="hidden" name="aktion" value="anlegen">
            <?php endif; ?>
            <p><label>Text<br><textarea name="text" rows="3" cols="60" maxlength="500" required autofocus><?= htmlspecialchars($_POST['text'] ?? $bearbeiten['text'] ?? '') ?></textarea></label></p>
            <p><label>Kategorie
                <select name="kategorie">
                    <option value="Neu">Neu</option>
                    <option value="Verbessert" <?= ($_POST['kategorie'] ?? $bearbeiten['kategorie'] ?? '') === 'Verbessert' ? 'selected' : '' ?>>Verbessert</option>
                </select></label></p>
            <p>Sichtbarkeit:
                <label><input type="radio" name="sichtbarkeit" value="intern" <?= ($_POST['sichtbarkeit'] ?? $bearbeiten['sichtbarkeit'] ?? 'intern') === 'intern' ? 'checked' : '' ?>> intern</label>
                <label><input type="radio" name="sichtbarkeit" value="oeffentlich" <?= ($_POST['sichtbarkeit'] ?? $bearbeiten['sichtbarkeit'] ?? '') === 'oeffentlich' ? 'checked' : '' ?>> öffentlich</label></p>
            <button type="submit"><?= $bearbeiten ? 'Speichern' : 'Hinzufügen' ?></button>
            <?php if ($bearbeiten): ?>
                <a href="version.php?id=<?= (int) $version['id'] ?>">Abbrechen</a>
            <?php endif; ?>
        </form>
        <?php endif; ?>
</body>
</html>