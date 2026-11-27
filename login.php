<?php
require_once __DIR__ . '/auth/auth.php';
if (is_logged_in()) { header('Location: ' . BASE_URL . '/admin/dashboard.php'); exit; }
seed_admin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $lockUntil = $_SESSION['lock_until'] ?? 0;

    if ($lockUntil > time()) {
        $error = 'Too many failed attempts. Try again in ' . ceil(($lockUntil - time()) / 60) . ' minute(s).';
    } elseif ($username === '' || $password === '' || strlen($username) > 100 || strlen($password) > 200) {
        $error = 'Please enter your username and password.';
    } else {
        $st = db()->prepare('SELECT id, username, password_hash FROM admins WHERE username = ? LIMIT 1');
        $st->execute([$username]);
        $admin = $st->fetch();
        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            unset($_SESSION['fails'], $_SESSION['lock_until']);
            if (password_needs_rehash($admin['password_hash'], PASSWORD_DEFAULT)) {
                db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), $admin['id']]);
            }
            db()->prepare('UPDATE admins SET last_login = NOW() WHERE id = ?')->execute([$admin['id']]);
            header('Location: ' . BASE_URL . '/admin/dashboard.php');
            exit;
        }
        $_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1;
        if ($_SESSION['fails'] >= MAX_LOGIN_ATTEMPTS) { $_SESSION['lock_until'] = time() + LOCKOUT_SECONDS; $_SESSION['fails'] = 0; }
        $error = 'Invalid username or password.';
        usleep(300000);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login | Inventory Monitoring</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="login-page">
<form method="post" class="card login-box" autocomplete="off">
    <h1>&#128230; Inventory Monitoring</h1>
    <p class="muted">Admin sign in</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?= csrf_field() ?>
    <label>Username<input type="text" name="username" maxlength="100" required autofocus value="<?= e($_POST['username'] ?? '') ?>"></label>
    <label>Password<input type="password" name="password" maxlength="200" required></label>
    <button type="submit" class="btn btn-primary btn-block">Login</button>
</form>
</body>
</html>
