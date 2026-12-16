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