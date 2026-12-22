<?php
// /PF80/ Veroeffentlichung in die Kanaele

// /PF80/ Text an den Discord-Webhook senden
// Rueckgabe: '' bei Erfolg, sonst Fehlermeldung (fuer /PF90/)
function discord_senden(string $webhookUrl, string $titel, string $text): string
{
    // Discord erlaubt hoechstens 2000 Zeichen pro Nachricht
    if (mb_strlen($text) > 2000) {
        return 'Text ist zu lang für Discord (max. 2000 Zeichen).';
    }

    $daten = [
        // Embed = Karte mit Titel und farbigem Balken
        'embeds' => [[
            'title' => $titel,
            'description' => $text,
            'color' => 0x5865F2,   // Balken links, Discord erwartet eine Zahl
        ]],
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
    $punkte = punkte_oeffentlich_laden($pdo, $versionId);
    $releaseNote = release_note_text($punkte);

    if (!kanal_erfolgreich($pdo, $versionId, 'directus')) {
        $daten = [
            'version' => 'v' . $version['versionsnummer'],
            'release_date' => $version['datum'],
            'release_notes' => $releaseNote,
            'description' => kurzbeschreibung($punkte),   // /PF55/
            'is_current' => true,                         // /PF85/ neue Version ist die aktuelle
        ];

        $fehler = directus_senden($config['directus_url'], $config['directus_token'], $daten);
        protokoll_schreiben($pdo, $versionId, 'directus', $fehler);

        if ($fehler !== '') {
            return $fehler;   // /PQ60/ Abbruch: Discord wird nicht versucht
        }
    }
    // /PF85/ danach alle anderen Eintraege umschalten
    // ausserhalb des if, damit es beim erneuten Senden wiederholt wird
    $fehler = directus_aktuell_setzen($config['directus_url'], $config['directus_token'], 'v' . $version['versionsnummer']);
    protokoll_schreiben($pdo, $versionId, 'directus', $fehler);

    if ($fehler !== '') {
        return $fehler;   // /PQ60/ Abbruch: Discord wird nicht versucht
    }

    // Discord: Versionsnummer als Titel der Karte, darunter das gemeinsame Template
    $discordText = discord_text($releaseNote);
    $fehler = discord_senden($config['discord_webhook_url'], discord_titel($version), $discordText);
    protokoll_schreiben($pdo, $versionId, 'discord', $fehler);

    if ($fehler !== '') {
        return $fehler;
    }

    version_status_setzen($pdo, $versionId, 'freigegeben', 'veroeffentlicht');
    return '';
}

// /PF80/ Release-Note als neuen Eintrag in Directus anlegen (REST-API)
// Rueckgabe: '' bei Erfolg, sonst Fehlermeldung (fuer /PF90/)
function directus_senden(string $url, string $token, array $daten): string
    {
        $ch = curl_init(rtrim($url, '/') . '/items/envoix_releases');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($daten));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $antwort = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlFehler = curl_error($ch);
        curl_close($ch);

        if ($antwort === false) {
            return 'Keine Verbindung zu Directus: ' . $curlFehler;
        }
        if ($status !== 200) {
            // Directus schickt den Grund als JSON: {"errors":[{"message":"..."}]}
            $json = json_decode($antwort, true);
            $grund = $json['errors'][0]['message'] ?? '';
            return 'Directus antwortete mit Status ' . $status . ': ' . $grund;
        }
        return '';
}

// /PF85/ alle anderen Eintraege auf is_current = false setzen
// darf wiederholt werden (bei „Erneut senden“ aendert sich nichts doppelt)
function directus_aktuell_setzen(string $url, string $token, string $neueVersion): string
    {
        $daten = [
            'query' => [
                'filter' => [
                    'is_current' => ['_eq' => true],
                    'version' => ['_neq' => $neueVersion],
                ],
            ],
            'data' => ['is_current' => false],
        ];

        $ch = curl_init(rtrim($url, '/') . '/items/envoix_releases');
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PATCH');   // aendern statt anlegen
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($daten));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $antwort = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlFehler = curl_error($ch);
        curl_close($ch);

        if ($antwort === false) {
            return 'Keine Verbindung zu Directus: ' . $curlFehler;
        }
        if ($status !== 200) {
            $json = json_decode($antwort, true);
            return 'Directus (is_current) antwortete mit Status ' . $status . ': ' . ($json['errors'][0]['message'] ?? '');
        }
        return '';
    }