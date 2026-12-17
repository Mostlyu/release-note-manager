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

// /PF90/ alle Versuche laden, neueste zuerst, mit Versionsnummer und Status
function protokoll_laden(PDO $pdo): array
{
    $stmt = $pdo->query(
        'SELECT veroeffentlichung.*, version.versionsnummer, version.status
         FROM veroeffentlichung
         JOIN version ON veroeffentlichung.version_id = version.id
         ORDER BY veroeffentlichung.zeitpunkt DESC, veroeffentlichung.id DESC'
    );
    return $stmt->fetchAll();
}

// /PF100/ wurde dieser Kanal fuer die Version schon erfolgreich beliefert?
function kanal_erfolgreich(PDO $pdo, int $versionId, string $kanal): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM veroeffentlichung
         WHERE version_id = ? AND kanal = ? AND ergebnis = ?'
    );
    $stmt->execute([$versionId, $kanal, 'erfolgreich']);
    return (int) $stmt->fetchColumn() > 0;
}