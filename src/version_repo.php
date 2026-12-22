<?php

// /PF70/ Entwuerfe zuerst: ENUM sortiert nach der Reihenfolge in schema.sql
// alle Datenbankzugriffe für die Tabelle version
function versionen_laden(PDO $pdo): array
{
    $stmt = $pdo->prepare('SELECT * FROM version ORDER BY status ASC,datum DESC, id DESC');
    $stmt->execute();
    return $stmt->fetchAll();
}

// /PF10/ neue version anlegen, gibt die neue id zurück
function version_anlegen(PDO $pdo, string $versionsnummer, string $datum): int
{
    $stmt = $pdo->prepare('INSERT INTO version (versionsnummer, datum)
        VALUES (?, ?)');
    $stmt->execute([$versionsnummer, $datum]);
    return (int) $pdo->lastInsertId();
}

// /PF10/ eine version anhand der id laden, null wenn nicht gefunden
function version_finden(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM version WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

// /PF70/ status ändern nur wenn die Version noch den erwarteten alten Status hat
function version_status_setzen(PDO $pdo, int $id, string $vonStatus, string $nachStatus): bool
{
    $stmt = $pdo->prepare('UPDATE version SET status = ? WHERE id = ? AND status = ?');
    $stmt->execute([$nachStatus, $id, $vonStatus]);
    return $stmt->rowCount() === 1;
}