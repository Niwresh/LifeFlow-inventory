<?php
require_once __DIR__ . '/../auth/auth.php';
require_login();
require_once __DIR__ . '/../includes/inventory_query.php';

$pdo  = db();
$safe = fn($v) => (is_string($v) && $v !== '' && strpos("=+-@\t\r", $v[0]) !== false) ? "'" . $v : $v; // block CSV formula injection
$type = $_GET['type'] ?? 'inventory';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . ($type === 'stockout' ? 'stock_out_history_' : 'inventory_') . date('Ymd_His') . '.csv"');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel reads it correctly

if ($type === 'stockout') {
    // ---- Full stock-out history: one row per stock-out transaction ----
    fputcsv($out, ['Stock Out ID', 'Date Out', 'Supply ID', 'Supply Name', 'Category', 'Quantity Out', 'Unit', 'Stock Before', 'Stock After', 'Remarks', 'Recorded At']);
    $st = $pdo->query('SELECT o.*, s.name, s.category, s.unit FROM stock_out o JOIN supplies s ON s.id = o.supply_id ORDER BY o.out_date DESC, o.id DESC');
    while ($r = $st->fetch()) {
        fputcsv($out, [$r['id'], $r['out_date'], $r['supply_id'], $safe($r['name']), $safe($r['category']), $r['quantity_out'], $r['unit'],
            $r['quantity_before'], $r['quantity_after'], $safe($r['remarks']), $r['created_at']]);
    }
} else {
    // ---- Inventory export (respects the current search/filter/sort) ----
    [$sql, $params] = inventory_query($_GET);
    $st = $pdo->prepare($sql); $st->execute($params);

    // Stock-out summary per supply
    $pdo->exec('SET SESSION group_concat_max_len = 100000');
    $outInfo = [];
    $q = $pdo->query("SELECT supply_id, SUM(quantity_out) AS total_out, MAX(out_date) AS last_out,
        GROUP_CONCAT(CONCAT(out_date, ' (', quantity_out, ')') ORDER BY out_date SEPARATOR '; ') AS dates
        FROM stock_out GROUP BY supply_id");
    foreach ($q as $o) $outInfo[$o['supply_id']] = $o;

    fputcsv($out, ['ID', 'Supply Name', 'Category', 'Description', 'Quantity', 'Unit', 'Minimum Stock', 'Supplier', 'Price', 'Status',
        'Stock In Date', 'Total Stock Out', 'Last Stock Out Date', 'Stock Out Dates (qty)', 'Date Added', 'Last Updated']);
    while ($r = $st->fetch()) {
        $o = $outInfo[$r['id']] ?? null;
        fputcsv($out, [$r['id'], $safe($r['name']), $safe($r['category']), $safe($r['description']), $r['quantity'], $r['unit'],
            $r['min_stock'], $safe($r['supplier']), number_format((float)($r['cost'] ?? 0), 2, '.', ''), $r['status'],
            $r['supply_date'] ?? substr($r['created_at'], 0, 10),
            $o['total_out'] ?? 0, $o['last_out'] ?? '', $o['dates'] ?? '',
            $r['created_at'], $r['updated_at']]);
    }
}
fclose($out);
exit;