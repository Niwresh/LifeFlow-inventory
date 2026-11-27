<?php
require_once __DIR__ . '/../auth/auth.php';
require_login();
require_once __DIR__ . '/../includes/inventory_query.php';
[$sql, $params] = inventory_query($_GET);
$st = db()->prepare($sql); $st->execute($params);

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="inventory_' . date('Ymd_His') . '.csv"');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel reads it correctly
fputcsv($out, ['ID', 'Supply Name', 'Category', 'Description', 'Quantity', 'Unit', 'Minimum Stock', 'Supplier', 'Price', 'Status', 'Date Added', 'Last Updated']);
$safe = fn($v) => (is_string($v) && $v !== '' && strpos("=+-@\t\r", $v[0]) !== false) ? "'" . $v : $v; // block CSV formula injection
while ($r = $st->fetch()) {
    fputcsv($out, [$r['id'], $safe($r['name']), $safe($r['category']), $safe($r['description']), $r['quantity'], $r['unit'],
        $r['min_stock'], $safe($r['supplier']), number_format((float)$r['cost'], 2, '.', ''), $r['status'], $r['created_at'], $r['updated_at']]);
}
fclose($out);
exit;
