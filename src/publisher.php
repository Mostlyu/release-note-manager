<?php
// /PF80/ Veroeffentlichung in die Kanaele

// /PF80/ Text an den Discord-Webhook senden
// Rueckgabe: '' bei Erfolg, sonst Fehlermeldung (fuer /PF90/)
function discord_senden(string $webhookUrl, string $text): string
{
    // Discord erlaubt hoechstens 2000 Zeichen pro Nachricht
    if (mb_strlen($text) > 2000) {
        return 'Text ist zu lang für Discord (max. 2000 Zeichen).';
    }

    $daten = [
        'content' => $text,
        'allowed_mentions' => ['parse' => []],
    ];

    $ch = curl_init($webhookUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($daten));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $antwort = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlFehler = curl_error($ch);
    curl_close($ch);

    if ($antwort === false) {
        return 'Keine Verbindung zu Discord: ' . $curlFehler;
    }
    if ($status !== 204) {
        return 'Discord antwortete mit Status ' . $status;
    }
    return '';
}

// /PF80/ /PQ60/ Version veroeffentlichen (ab AP11: zuerst Directus, dann Discord)
// Rueckgabe: '' bei Erfolg, sonst Fehlermeldung
function version_veroeffentlichen(PDO $pdo, array $version): string
{
    $config = require __DIR__ . '/../config/config.php';
    $versionId = (int) $version['id'];
    $releaseNote = release_note_text(punkte_oeffentlich_laden($pdo, $versionId));

    // Discord: Versionsnummer fett als Ueberschrift, darunter das gemeinsame Template
    $discordText = '**Version ' . $version['versionsnummer'] . "**\n\n" . $releaseNote;
    $fehler = discord_senden($config['discord_webhook_url'], $discordText);
    protokoll_schreiben($pdo, $versionId, 'discord', $fehler);

    if ($fehler !== '') {
        return $fehler;
    }

    version_status_setzen($pdo, $versionId, 'freigegeben', 'veroeffentlicht');
    return '';
}