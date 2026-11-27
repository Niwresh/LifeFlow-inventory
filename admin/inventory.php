<?php
require_once __DIR__ . '/../auth/auth.php';
require_login();
require_once __DIR__ . '/../includes/inventory_query.php';
$pdo = db();
[$sql, $params] = inventory_query($_GET);
$st = $pdo->prepare($sql); $st->execute($params);
$rows = $st->fetchAll();
$cats = $pdo->query('SELECT DISTINCT category FROM supplies ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);

$q = trim($_GET['q'] ?? ''); $cat = $_GET['category'] ?? ''; $stat = $_GET['status'] ?? '';
$sort = $_GET['sort'] ?? 'id'; $dir = strtoupper($_GET['dir'] ?? '') === 'DESC' ? 'DESC' : 'ASC';
function sort_link(string $col, string $label, string $sort, string $dir): string {
    $nd = ($sort === $col && $dir === 'ASC') ? 'DESC' : 'ASC';
    $qs = http_build_query(array_merge($_GET, ['sort' => $col, 'dir' => $nd]));
    $arrow = $sort === $col ? ($dir === 'ASC' ? ' ▲' : ' ▼') : '';
    return '<a href="?' . e($qs) . '">' . e($label) . $arrow . '</a>';
}
$exportQs = http_build_query(array_filter(['q' => $q, 'category' => $cat, 'status' => $stat, 'sort' => $sort, 'dir' => $dir]));
$pageTitle = 'Inventory'; $active = 'inventory';
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <form method="get" class="filters">
        <input type="search" name="q" placeholder="Search name, supplier, category..." value="<?= e($q) ?>">
        <select name="category"><option value="">All Categories</option>
            <?php foreach ($cats as $c) echo '<option' . ($cat === $c ? ' selected' : '') . '>' . e($c) . '</option>'; ?></select>
        <select name="status"><option value="">All Status</option>
            <?php foreach (['In Stock', 'Low Stock', 'Out of Stock'] as $o) echo '<option' . ($stat === $o ? ' selected' : '') . '>' . e($o) . '</option>'; ?></select>
        <input type="hidden" name="sort" value="<?= e($sort) ?>"><input type="hidden" name="dir" value="<?= e($dir) ?>">
        <button class="btn btn-primary" type="submit">Search</button>
        <a class="btn btn-light" href="inventory.php">Reset</a>
        <span class="spacer"></span>
        <a class="btn btn-light" href="export_csv.php?<?= e($exportQs) ?>">&#11015; Export CSV</a>
        <a class="btn btn-primary" href="add_supply.php">+ Add Supply</a>
    </form>
</div>

<div class="card">
    <p class="muted"><?= count($rows) ?> record(s) found</p>
    <div class="table-wrap"><table>
        <thead><tr>
            <th><?= sort_link('id', 'ID', $sort, $dir) ?></th><th><?= sort_link('name', 'Supply Name', $sort, $dir) ?></th>
            <th><?= sort_link('category', 'Category', $sort, $dir) ?></th><th><?= sort_link('quantity', 'Quantity', $sort, $dir) ?></th>
            <th>Unit</th><th><?= sort_link('supplier', 'Supplier', $sort, $dir) ?></th><th><?= sort_link('cost', 'Price', $sort, $dir) ?></th>
            <th>Status</th><th><?= sort_link('updated_at', 'Last Updated', $sort, $dir) ?></th><th>Actions</th>
        </tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= (int)$r['id'] ?></td><td><strong><?= e($r['name']) ?></strong></td><td><?= e($r['category']) ?></td>
                <td><?= (int)$r['quantity'] ?> <small class="muted">(min <?= (int)$r['min_stock'] ?>)</small></td>
                <td><?= e($r['unit']) ?></td><td><?= e($r['supplier']) ?></td><td><?= number_format((float)$r['cost'], 2) ?></td>
                <td><span class="badge <?= status_class($r['status']) ?>"><?= e($r['status']) ?></span></td>
                <td><?= e(date('M d, Y h:i A', strtotime($r['updated_at']))) ?></td>
                <td class="row-actions">
                    <a class="btn btn-sm btn-light" href="edit_supply.php?id=<?= (int)$r['id'] ?>">Edit</a>
                    <form method="post" action="delete_supply.php" data-confirm="Delete '<?= e($r['name']) ?>'? This cannot be undone.">
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                        <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; if (!$rows): ?><tr><td colspan="10" class="empty">No supplies found.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
