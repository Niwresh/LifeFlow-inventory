<?php
require_once __DIR__ . '/../auth/auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: inventory.php'); exit; }
csrf_check();
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($id) {
    $st = db()->prepare('DELETE FROM supplies WHERE id = ?');
    $st->execute([$id]);
    $st->rowCount() ? flash('Supply deleted.') : flash('Supply not found.', 'danger');
} else {
    flash('Invalid supply ID.', 'danger');
}
header('Location: inventory.php');
exit;
