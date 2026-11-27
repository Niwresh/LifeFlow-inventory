<?php
// ---- Database (change if your MySQL has a password) ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'inventory_monitoring_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// ---- URL path of the project under htdocs ----
define('BASE_URL', '/inventory-monitoring');

// ---- Initial admin account (EDIT HERE) ----
// Used only to create the first row in the `admins` table (password is stored hashed).
// To change later: delete the row in `admins` (phpMyAdmin), edit these, then open login.php.
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123');

// ---- Login protection ----
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_SECONDS', 300);
