INSERT INTO version (versionsnummer, datum, beschreibung)
VALUES ('v4.4.0', '2026-12-14', 'Rechnungen nach Datum filtern.');

INSERT INTO aenderungspunkt (version_id, text, sichtbarkeit)
VALUES (1, 'Du kannst Rechnungen jetzt nach Datum filtern.', 'oeffentlich'),
       (1, 'Interne Bibliothek aktualisiert.', 'intern');
