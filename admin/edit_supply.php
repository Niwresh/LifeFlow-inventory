<?php
require_once __DIR__ . '/../auth/auth.php';
require_login();
require_once __DIR__ . '/../includes/supply_form.php';
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$st = db()->prepare('SELECT * FROM supplies WHERE id = ?');
$st->execute([$id ?: 0]);
$row = $st->fetch();
if (!$row) { flash('Supply not found.', 'danger'); header('Location: inventory.php'); exit; }
$errors = []; $d = $row;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$errors, $d] = validate_supply($_POST);
    if (!$errors) {
        db()->prepare('UPDATE supplies SET name=?, category=?, description=?, quantity=?, unit=?, min_stock=?, supplier=?, cost=? WHERE id=?')
            ->execute([$d['name'], $d['category'], $d['description'], (int)$d['quantity'], $d['unit'], (int)$d['min_stock'], $d['supplier'], $d['cost'], $id]);
        flash('Supply updated successfully.');
        header('Location: inventory.php'); exit;
    }
}
$pageTitle = 'Edit Supply #' . $id; $active = 'inventory';
include __DIR__ . '/../includes/header.php';
render_supply_form($d, $errors, 'Update Supply');
include __DIR__ . '/../includes/footer.php';
