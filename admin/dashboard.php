<?php
require_once __DIR__ . '/../auth/auth.php';
require_login();
$pdo = db();
$s = $pdo->query('SELECT COUNT(*) AS total, COALESCE(SUM(quantity),0) AS qty,
    COALESCE(SUM(quantity > 0 AND quantity <= min_stock),0) AS low,
    COALESCE(SUM(quantity <= 0),0) AS outs FROM supplies')->fetch();
$recent = $pdo->query('SELECT *, ' . STATUS_SQL . ' AS status FROM supplies ORDER BY created_at DESC, id DESC LIMIT 5')->fetchAll();
$pageTitle = 'Dashboard'; $active = 'dashboard';
include __DIR__ . '/../includes/header.php';
?>
<div class="cards">
    <div class="card stat"><span>Total Supplies</span><strong><?= (int)$s['total'] ?></strong></div>
    <div class="card stat"><span>Total Stock Quantity</span><strong><?= number_format((int)$s['qty']) ?></strong></div>
    <div class="card stat warn"><span>Low Stock Items</span><strong><?= (int)$s['low'] ?></strong></div>
    <div class="card stat danger"><span>Out-of-Stock Items</span><strong><?= (int)$s['outs'] ?></strong></div>
</div>

<div class="card">
    <h2>Quick Actions</h2>
    <div class="actions">
        <a class="btn btn-primary" href="add_supply.php">+ Add Supply</a>
        <a class="btn btn-light" href="inventory.php">View Inventory</a>
        <a class="btn btn-light" href="export_csv.php">Export CSV</a>
    </div>
</div>

<div class="card">
    <h2>Recently Added Supplies</h2>
    <div class="table-wrap"><table>
        <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Qty</th><th>Status</th><th>Date Added</th></tr></thead>
        <tbody>
        <?php foreach ($recent as $r): ?>
            <tr><td><?= (int)$r['id'] ?></td><td><?= e($r['name']) ?></td><td><?= e($r['category']) ?></td>
                <td><?= (int)$r['quantity'] . ' ' . e($r['unit']) ?></td>
                <td><span class="badge <?= status_class($r['status']) ?>"><?= e($r['status']) ?></span></td>
                <td><?= e(date('M d, Y', strtotime($r['created_at']))) ?></td></tr>
        <?php endforeach; if (!$recent): ?><tr><td colspan="6" class="empty">No supplies yet.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
