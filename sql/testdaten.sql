INSERT INTO version (versionsnummer, datum, beschreibung)
VALUES ('v4.4.0', '2026-12-14', 'Rechnungen nach Datum filtern.');

INSERT INTO aenderungspunkt (version_id, text, kategorie, sichtbarkeit)
VALUES (1, 'Du kannst Rechnungen jetzt nach Datum filtern.', 'Neu', 'oeffentlich'),
       (1, 'Interne Bibliothek aktualisiert.', 'Verbessert', 'intern');

UPDATE version SET versionsnummer = REPLACE(versionsnummer, 'v', '') WHERE versionsnummer LIKE 'v%';