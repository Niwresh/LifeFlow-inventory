<?php
// Builds the filtered/sorted inventory query. Shared by inventory.php and export_csv.php.
function inventory_query(array $g): array {
    $where = []; $p = [];
    $q = trim($g['q'] ?? '');
    if ($q !== '') { $where[] = '(name LIKE ? OR supplier LIKE ? OR description LIKE ? OR category LIKE ?)'; $l = "%$q%"; array_push($p, $l, $l, $l, $l); }
    $c = trim($g['category'] ?? '');
    if ($c !== '') { $where[] = 'category = ?'; $p[] = $c; }
    $s = $g['status'] ?? '';
    if (in_array($s, ['In Stock', 'Low Stock', 'Out of Stock'], true)) { $where[] = '(' . STATUS_SQL . ') = ?'; $p[] = $s; }
    $cols = ['id', 'name', 'category', 'quantity', 'supplier', 'cost', 'updated_at'];
    $sort = in_array($g['sort'] ?? '', $cols, true) ? $g['sort'] : 'id';
    $dir = strtoupper($g['dir'] ?? '') === 'DESC' ? 'DESC' : 'ASC';
    $sql = 'SELECT *, ' . STATUS_SQL . ' AS status FROM supplies' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY $sort $dir";
    return [$sql, $p];
}
