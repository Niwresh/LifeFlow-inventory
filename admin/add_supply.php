<?php
require_once __DIR__ . '/../auth/auth.php';
require_login();
require_once __DIR__ . '/../includes/supply_form.php';

// Dropdown options
$categories = ['Office Supply', 'Janitor Supplies', 'Medical Supplies', 'Technician Supply'];
$suppliers  = ['AMZ Medical Supplies', 'BrightLink', 'Luke Medical Supplies', 'RX Generics Supplies'];

$errors = [];
$d = ['name' => '', 'category' => '', 'description' => '', 'quantity' => '0', 'unit' => 'pcs', 'min_stock' => '10', 'supplier' => '', 'supply_date' => date('Y-m-d')];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $supplyDate = trim($_POST['supply_date'] ?? '');
    $_POST['cost'] = '0'; // cost field was removed; keeps validate_supply() from complaining
    [$errors, $d] = validate_supply($_POST);
    $d['supply_date'] = $supplyDate;

    // Date must be a valid YYYY-MM-DD
    $dt = DateTime::createFromFormat('Y-m-d', $supplyDate);
    if (!$dt || $dt->format('Y-m-d') !== $supplyDate) {
        $errors['supply_date'] = 'Please enter a valid date.';
    }

    // Category must be one of the allowed choices
    if (!in_array($d['category'], $categories, true)) {
        $errors['category'] = 'Please choose a valid category.';
    }

    if (!$errors) {
        db()->prepare('INSERT INTO supplies (name, category, description, quantity, unit, min_stock, supplier, supply_date) VALUES (?,?,?,?,?,?,?,?)')
            ->execute([$d['name'], $d['category'], $d['description'], (int)$d['quantity'], $d['unit'], (int)$d['min_stock'], $d['supplier'], $d['supply_date']]);
        flash('Supply added successfully.');
        header('Location: inventory.php'); exit;
    }
}

$pageTitle = 'Add Supply'; $active = 'add';
include __DIR__ . '/../includes/header.php';

if (!function_exists('e')) {
    function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}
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
    <?= csrf_field() ?> <!-- use the same CSRF helper your supply_form.php uses -->

    <div class="form-group">
        <label for="name">Name</label>
        <input type="text" name="name" id="name" value="<?= e($d['name']) ?>" required>
    </div>

    <!-- CATEGORY: dropdown with fixed choices -->
    <div class="form-group">
        <label for="category">Category</label>
        <select name="category" id="category" required>
            <option value="">-- Choose category --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= e($c) ?>" <?= $d['category'] === $c ? 'selected' : '' ?>>
                    <?= e($c) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea name="description" id="description" rows="3"><?= e($d['description']) ?></textarea>
    </div>

    <div class="form-group">
        <label for="quantity">Quantity</label>
        <input type="number" name="quantity" id="quantity" min="0" value="<?= e($d['quantity']) ?>">
    </div>

    <div class="form-group">
        <label for="unit">Unit</label>
        <select name="unit" id="unit">
            <?php
            // Replace this list with the unit options from your original form
            $units = ['pcs', 'box', 'pack', 'set', 'bottle', 'roll', 'ream', 'pair', 'liter', 'kg'];
            if ($d['unit'] !== '' && !in_array($d['unit'], $units, true)) { $units[] = $d['unit']; }
            foreach ($units as $u): ?>
                <option value="<?= e($u) ?>" <?= $d['unit'] === $u ? 'selected' : '' ?>><?= e($u) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="min_stock">Minimum Stock</label>
        <input type="number" name="min_stock" id="min_stock" min="0" value="<?= e($d['min_stock']) ?>">
    </div>

    <!-- SUPPLIER: pick from the list OR type your own -->
    <div class="form-group">
        <label for="supplier">Supplier</label>
        <input type="text" name="supplier" id="supplier"
               list="supplier-list"
               value="<?= e($d['supplier']) ?>"
               placeholder="Choose or type a supplier"
               autocomplete="off">
        <datalist id="supplier-list">
            <?php foreach ($suppliers as $s): ?>
                <option value="<?= e($s) ?>"></option>
            <?php endforeach; ?>
        </datalist>
    </div>

    <div class="form-group">
        <label for="supply_date">Date</label>
        <input type="date" name="supply_date" id="supply_date" value="<?= e($d['supply_date']) ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Save Supply</button>
    <a href="inventory.php" class="btn">Cancel</a>
</form>

<style>
    /* Keeps the supplier dropdown arrow always visible */
    input[list]::-webkit-calendar-picker-indicator { opacity: 1; }
</style>

<?php include __DIR__ . '/../includes/footer.php'; ?>