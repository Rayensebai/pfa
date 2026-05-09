<?php
function url($path = '/') {
    return rtrim(APP_URL, '/') . '/' . ltrim($path, '/');
}

function e($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'utf-8'); }

function normalizeRole(string $role): string {
    $role = strtolower(trim($role));
    return str_replace([' ', '-', '_'], '', $role);
}

function roleTableName(string $role): ?string {
    $role = normalizeRole($role);
    return match ($role) {
        'administrateur' => 'administrateur',
        'chercheur'      => 'chercheur',
        'technicien'     => 'technicien',
        'responsablefin' => 'responsablefin',
        default          => null,
    };
}

function roleIdColumn(string $role): ?string {
    $role = normalizeRole($role);
    return match ($role) {
        'administrateur' => 'idadmin',
        'chercheur'      => 'idch',
        'technicien'     => 'idtech',
        'responsablefin' => 'idresp',
        default          => null,
    };
}

function roleLabel(string $role): string {
    $r = normalizeRole($role);
    return match ($r) {
        'administrateur' => 'Administrateur',
        'chercheur' => 'Chercheur',
        'technicien' => 'Technicien',
        'responsablefin', 'responsablefinancier' => 'Responsable Financier',
        default => ucfirst($role),
    };
}

function nextTableIdPDO(PDO $pdo, string $table, string $idColumn): int {
    $sql = sprintf('SELECT COALESCE(MAX(%s), 0) + 1 AS next_id FROM %s', $idColumn, $table);
    $stmt = $pdo->query($sql);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return (int)($row['next_id'] ?? 1);
}
