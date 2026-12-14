CREATE TABLE version (
  id INT AUTO_INCREMENT PRIMARY KEY,
  versionsnummer VARCHAR(50) NOT NULL UNIQUE,
  datum DATE NOT NULL,
  beschreibung VARCHAR(250),
  status ENUM('Entwurf','freigegeben','veroeffentlicht') NOT NULL
);

CREATE TABLE aenderungspunkt (
    id INT AUTO_INCREMENT PRIMARY KEY,
    version_id INT NOT NULL,
    text TEXT NOT NULL,
    kategorie ENUM('Neu','Verbessert') NOT NULL,
    sichtbarkeit ENUM('intern','oeffentlich') NOT NULL,
    FOREIGN KEY (version_id) REFERENCES version(id) ON DELETE RESTRICT
);

CREATE TABLE veroeffentlichung (
    id INT AUTO_INCREMENT PRIMARY KEY,
    version_id INT NOT NULL,
    kanal ENUM('directus', 'discord') NOT NULL,
    zeitpunkt DATETIME NOT NULL,
    ergebnis ENUM('erfolgreich', 'fehlgeschlagen') NOT NULL,
    fehlermeldung TEXT NULL,
    FOREIGN KEY (version_id) REFERENCES version(id) ON DELETE RESTRICT
);