<?php
require_once __DIR__ . '/../auth/auth.php';
require_login();
$pageTitle = $pageTitle ?? 'Admin';
$active = $active ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | Inventory Monitoring</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="layout">
<?php include __DIR__ . '/sidebar.php'; ?>
<main class="main">
    <header class="topbar">
        <button class="menu-btn" id="menuBtn" aria-label="Menu">&#9776;</button>
        <h1><?= e($pageTitle) ?></h1>
        <span class="user">Hi, <?= e($_SESSION['admin_name'] ?? 'Admin') ?></span>
    </header>
    <section class="content">
<?php if ($f = flash()): ?>
        <div class="alert alert-<?= e($f[1]) ?>"><?= e($f[0]) ?></div>
<?php endif; ?>
