<?php
const UNITS = ['pcs', 'box', 'pack', 'set', 'roll', 'ream', 'bottle', 'kg', 'liter', 'meter'];

function validate_supply(array $in): array {
    $d = [
        'name' => trim($in['name'] ?? ''), 'category' => trim($in['category'] ?? ''),
        'description' => trim($in['description'] ?? ''), 'quantity' => trim($in['quantity'] ?? ''),
        'unit' => trim($in['unit'] ?? ''), 'min_stock' => trim($in['min_stock'] ?? ''),
        'supplier' => trim($in['supplier'] ?? ''), 'cost' => trim($in['cost'] ?? ''),
    ];
    $err = [];
    if ($d['name'] === '' || mb_strlen($d['name']) > 150) $err[] = 'Supply name is required (max 150 characters).';
    if ($d['category'] === '' || mb_strlen($d['category']) > 100) $err[] = 'Category is required (max 100 characters).';
    if (mb_strlen($d['description']) > 1000) $err[] = 'Description is too long (max 1000 characters).';
    if (!ctype_digit($d['quantity'])) $err[] = 'Quantity must be a whole number, 0 or more.';
    if (!in_array($d['unit'], UNITS, true)) $err[] = 'Please choose a valid unit.';
    if (!ctype_digit($d['min_stock'])) $err[] = 'Minimum stock level must be a whole number, 0 or more.';
    if (mb_strlen($d['supplier']) > 150) $err[] = 'Supplier is too long (max 150 characters).';
    if (!is_numeric($d['cost']) || (float)$d['cost'] < 0 || (float)$d['cost'] > 99999999) $err[] = 'Price must be a number, 0 or more.';
    return [$err, $d];
}

function render_supply_form(array $d, array $errors, string $btn): void {
    $cats = db()->query('SELECT DISTINCT category FROM supplies ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
    foreach ($errors as $er) echo '<div class="alert alert-danger">' . e($er) . '</div>';
    ?>
    <form method="post" class="card form-grid" novalidate>
        <?= csrf_field() ?>
        <label class="full">Supply Name *<input type="text" name="name" maxlength="150" required value="<?= e($d['name']) ?>"></label>
        <label>Category *<input type="text" name="category" list="cats" maxlength="100" required value="<?= e($d['category']) ?>">
            <datalist id="cats"><?php foreach ($cats as $c) echo '<option value="' . e($c) . '">'; ?></datalist></label>
        <label>Supplier<input type="text" name="supplier" maxlength="150" value="<?= e($d['supplier']) ?>"></label>
        <label>Quantity *<input type="number" name="quantity" min="0" step="1" required value="<?= e($d['quantity']) ?>"></label>
        <label>Unit *<select name="unit" required><?php foreach (UNITS as $u) echo '<option' . ($d['unit'] === $u ? ' selected' : '') . '>' . e($u) . '</option>'; ?></select></label>
        <label>Minimum Stock Level *<input type="number" name="min_stock" min="0" step="1" required value="<?= e($d['min_stock']) ?>"></label>
        <label>Price / Cost (per unit) *<input type="number" name="cost" min="0" step="0.01" required value="<?= e($d['cost']) ?>"></label>
        <label class="full">Description<textarea name="description" rows="3" maxlength="1000"><?= e($d['description']) ?></textarea></label>
        <div class="full actions">
            <button type="submit" class="btn btn-primary"><?= e($btn) ?></button>
            <a href="<?= BASE_URL ?>/admin/inventory.php" class="btn btn-light">Cancel</a>
        </div>
    </form>
    <?php
}
