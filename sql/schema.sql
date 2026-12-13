CREATE TABLE version (
  id INT AUTO_INCREMENT PRIMARY KEY,
  versionsnummer VARCHAR(50),
  datum DATE,
  status ENUM('Entwurf','freigegeben','veroeffentlicht') NOT NULL
);

CREATE TABLE aenderungspunkt (
    id INT AUTO_INCREMENT PRIMARY KEY,
    version_id INT NOT NULL,
    text VARCHAR(250),
    sichtbarkeit ENUM('intern','oeffentlich') NOT NULL,
    FOREIGN KEY (version_id) REFERENCES version(id) ON DELETE RESTRICT
);

CREATE TABLE veroeffentlichung (
    id INT AUTO_INCREMENT PRIMARY KEY,
    version_id INT NOT NULL,
    kanal ENUM('directus', 'discord'),
    zietpunkt DATETIME,
    ergebnis ENUM('erfolgreich', 'fehlgeschlagen'),
    fehlermeldung VARCHAR(250) NULL,
    FOREIGN KEY (version_id) REFERENCES version(id) ON DELETE RESTRICT
);