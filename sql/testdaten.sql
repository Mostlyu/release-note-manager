INSERT INTO version (versionsnummer, datum)
VALUES ('4.4.0', '2026-12-14');

INSERT INTO aenderungspunkt (version_id, text, kategorie, sichtbarkeit)
VALUES (1, 'Du kannst Rechnungen jetzt nach Datum filtern.', 'Neu', 'oeffentlich'),
       (1, 'Interne Bibliothek aktualisiert.', 'Verbessert', 'intern');


