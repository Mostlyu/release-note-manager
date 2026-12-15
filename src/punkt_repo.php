<?php

// alle Datenbankzugriffe für die Tabelle aenderungspunkt
// /PF20/ alle änderungspunkte einer version laden
function punkte_laden(PDO $pdo, int $versionId): array
{
    $stmt = $pdo->prepare('SELECT * FROM aenderungspunkt WHERE version_id = ? ORDER BY id ASC');
    $stmt->execute([$versionId]);
    return $stmt->fetchAll();
}

//PF20/ /PF30/ neuen änderungspunkt anlegen, gibt die neue id zurück
function punkt_anlegen(PDO $pdo, int $versionId, string $text, string $kategorie, string $sichtbarkeit): int
{
    $stmt = $pdo->prepare('INSERT INTO aenderungspunkt (version_id, text, kategorie, sichtbarkeit)
        VALUES (?, ?, ?, ?)');
    $stmt->execute([$versionId, $text, $kategorie, $sichtbarkeit]);
    return (int) $pdo->lastInsertId();
}

// /PF40/ aenderungspunkt bearbeiten
function punkt_aendern(PDO $pdo, int $id, string $text, string $kategorie, string $sichtbarkeit, int $versionId): void
{
    $stmt = $pdo->prepare('UPDATE aenderungspunkt SET text = ?, kategorie = ?, sichtbarkeit = ? WHERE id = ? AND version_id = ?');
    $stmt->execute([$text, $kategorie, $sichtbarkeit, $id, $versionId]);
}

// /PF40/ aenderungspunkt löschen
function punkt_loeschen(PDO $pdo, int $id, int $versionId): void
{
    $stmt = $pdo->prepare('DELETE FROM aenderungspunkt WHERE id = ? AND version_id = ?');
    $stmt->execute([$id, $versionId]);
}

// /PF50/ Nur öffentliche Änderungspunkte einer Version laden
function punkte_oeffentlich_laden(PDO $pdo, int $versionId): array
{
    $stmt = $pdo->prepare('SELECT * FROM aenderungspunkt WHERE version_id = ? AND sichtbarkeit = ? ORDER BY id ASC');
    $stmt->execute([$versionId, 'oeffentlich']);
    return $stmt->fetchAll();
}