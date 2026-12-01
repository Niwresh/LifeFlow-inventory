<?php
require_once __DIR__ . '/../auth/auth.php';
require_login();

$errors = [];
$d = ['supply_id' => (string)(filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT) ?: ''), 'quantity_out' => '', 'out_date' => date('Y-m-d'), 'remarks' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $d['supply_id']    = trim($_POST['supply_id'] ?? '');
    $d['quantity_out'] = trim($_POST['quantity_out'] ?? '');
    $d['out_date']     = trim($_POST['out_date'] ?? '');
    $d['remarks']      = trim($_POST['remarks'] ?? '');

    if (!ctype_digit($d['supply_id']) || (int)$d['supply_id'] < 1) {
        $errors['supply_id'] = 'Please choose a supply.';
    }
    if (!ctype_digit($d['quantity_out']) || (int)$d['quantity_out'] < 1) {
        $errors['quantity_out'] = 'Stock-out quantity must be a whole number of 1 or more.';
    }
    $dt = DateTime::createFromFormat('Y-m-d', $d['out_date']);
    if (!$dt || $dt->format('Y-m-d') !== $d['out_date']) {
        $errors['out_date'] = 'Please enter a valid date.';
    }
    if (mb_strlen($d['remarks']) > 255) {
        $errors['remarks'] = 'Remarks are too long (max 255 characters).';
    }

    if (!$errors) {
        $pdo = db();
        try {
            $pdo->beginTransaction();
            // Lock the row so two admins can't deduct the same stock at once
            $st = $pdo->prepare('SELECT name, quantity, unit FROM supplies WHERE id = ? FOR UPDATE');
            $st->execute([(int)$d['supply_id']]);
            $item = $st->fetch();
            $out = (int)$d['quantity_out'];

            if (!$item) {
                $errors['supply_id'] = 'Supply not found.';
                $pdo->rollBack();
            } elseif ($out > (int)$item['quantity']) {
                $errors['quantity_out'] = 'Not enough stock. Only ' . (int)$item['quantity'] . ' ' . $item['unit'] . ' available for "' . $item['name'] . '".';
                $pdo->rollBack();
            } else {
                $before = (int)$item['quantity'];
                $pdo->prepare('UPDATE supplies SET quantity = quantity - ? WHERE id = ?')->execute([$out, (int)$d['supply_id']]);
                $pdo->prepare('INSERT INTO stock_out (supply_id, quantity_out, quantity_before, quantity_after, out_date, remarks, created_by) VALUES (?,?,?,?,?,?,?)')
                    ->execute([(int)$d['supply_id'], $out, $before, $before - $out, $d['out_date'], $d['remarks'], $_SESSION['admin_id']]);
                $pdo->commit();
                flash("Stock out recorded: $out {$item['unit']} of {$item['name']} (remaining: " . ($before - $out) . ').');
                header('Location: inventory.php'); exit;
            }
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            error_log($ex->getMessage());
            $errors['db'] = 'Could not save. Make sure you imported the stock_out table (stock_out.sql).';
        }
    }
}

$supplies = db()->query('SELECT id, name, unit, quantity FROM supplies ORDER BY name')->fetchAll();

$pageTitle = 'Stock Out'; $active = 'stockout';
include __DIR__ . '/../includes/header.php';
?>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post">
    <?= csrf_field() ?>

    <!-- SUPPLY: pick the item that is going out -->
    <div class="form-group">
        <label for="supply_id">Supply</label>
        <select name="supply_id" id="supply_id" required>
            <option value="">-- Choose supply --</option>
            <?php foreach ($supplies as $s): ?>
                <option value="<?= (int)$s['id'] ?>"
                        data-stock="<?= (int)$s['quantity'] ?>"
                        data-unit="<?= e($s['unit']) ?>"
                        <?= (string)$s['id'] === $d['supply_id'] ? 'selected' : '' ?>>
                    <?= e($s['name']) ?> (Stock: <?= (int)$s['quantity'] ?> <?= e($s['unit']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <small id="stock-hint" class="muted"></small>
    </div>

    <div class="form-group">
        <label for="quantity_out">Total Quantity Out</label>
        <input type="number" name="quantity_out" id="quantity_out" min="1" step="1" value="<?= e($d['quantity_out']) ?>" required>
    </div>

    <div class="form-group">
        <label for="out_date">Date</label>
        <input type="date" name="out_date" id="out_date" value="<?= e($d['out_date']) ?>" required>
    </div>

    <div class="form-group">
        <label for="remarks">Remarks (optional)</label>
        <input type="text" name="remarks" id="remarks" maxlength="255" value="<?= e($d['remarks']) ?>" placeholder="e.g. Issued to Nursing Dept.">
    </div>

    <button type="submit" class="btn btn-primary">Save Stock Out</button>
    <a href="inventory.php" class="btn">Cancel</a>
</form>

<script>
// Shows available stock and stops the quantity from going above it
(function () {
    var sel = document.getElementById('supply_id'), qty = document.getElementById('quantity_out'), hint = document.getElementById('stock-hint');
    function update() {
        var o = sel.options[sel.selectedIndex];
        if (o && o.dataset.stock !== undefined) {
            qty.max = o.dataset.stock;
            hint.textContent = 'Available: ' + o.dataset.stock + ' ' + o.dataset.unit;
        } else { qty.removeAttribute('max'); hint.textContent = ''; }
    }
    sel.addEventListener('change', update); update();
})();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
