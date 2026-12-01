<aside class="sidebar" id="sidebar">
    <div class="brand">&#128230; Inventory</div>
    <nav>
        <a href="<?= BASE_URL ?>/admin/dashboard.php" class="<?= $active === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
        <a href="<?= BASE_URL ?>/admin/inventory.php" class="<?= $active === 'inventory' ? 'active' : '' ?>">Inventory</a>
        <a href="<?= BASE_URL ?>/admin/add_supply.php" class="<?= $active === 'add' ? 'active' : '' ?>">Add Supply</a>
        <a href="<?= BASE_URL ?>/admin/stock_out.php" class="<?= $active === 'stockout' ? 'active' : '' ?>">Stock Out</a>
        <a href="<?= BASE_URL ?>/admin/export_csv.php">Export CSV</a>
    </nav>
    <form method="post" action="<?= BASE_URL ?>/logout.php" class="logout">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-light btn-block">Logout</button>
    </form>
</aside>