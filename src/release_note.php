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