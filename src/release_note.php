<?php
// /PQ20/ ein gemeinsames Template fuer Directus und Discord (Markdown)

function release_note_text(array $punkte): string
{
    $text = '';

    foreach (['Neu', 'Verbessert'] as $kategorie) {
        // Punkte dieser Kategorie sammeln
        $zeilen = [];
        foreach ($punkte as $punkt) {
            if ($punkt['kategorie'] === $kategorie && $punkt['sichtbarkeit'] === 'oeffentlich') {
                $zeilen[] = '- ' . $punkt['text'];
            }
        }

        // leere Kategorie: keine Ueberschrift ausgeben
        if (count($zeilen) === 0) {
            continue;
        }

        $text .= '## ' . $kategorie . "\n\n" . implode("\n", $zeilen) . "\n\n";
    }

    return trim($text);
}

// /PF55/ Kurzbeschreibung fuer Directus (description):
// oeffentliche Punkte mit Komma verbinden, hoechstens 500 Zeichen
function kurzbeschreibung(array $punkte): string
{
    $texte = [];
    foreach ($punkte as $punkt) {
        // zweite Sicherung fuer /PF50/, wie in release_note_text()
        if ($punkt['sichtbarkeit'] === 'oeffentlich') {
            $texte[] = $punkt['text'];
        }
    }
    $text = implode(', ', $texte);
    return mb_substr($text, 0, 500);
}

// /PF80/ Titel der Discord-Karte
function discord_titel(array $version): string
{
    return '🚀 Envoix ' . $version['versionsnummer'];
}

// /PQ20/ gemeinsames Template, nur die Ueberschriften fuer Discord anpassen
function discord_text(string $releaseNote): string
{
    return str_replace(
        ['## Neu', '## Verbessert'],
        ['**✨ Neu**', '**🛠️ Verbessert**'],
        $releaseNote
    );
}
