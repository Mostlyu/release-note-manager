<?php
// /PF90/ Veroeffentlichungsversuche protokollieren

// $fehler: '' bei Erfolg, sonst Fehlermeldung (wie bei discord_senden)
function protokoll_schreiben(PDO $pdo, int $versionId, string $kanal, string $fehler): void
{
    $ergebnis = $fehler === '' ? 'erfolgreich' : 'fehlgeschlagen';

    $stmt = $pdo->prepare(
        'INSERT INTO veroeffentlichung (version_id, kanal, zeitpunkt, ergebnis, fehlermeldung)
         VALUES (?, ?, NOW(), ?, ?)'
    );
    $stmt->execute([$versionId, $kanal, $ergebnis, $fehler === '' ? null : $fehler]);
}