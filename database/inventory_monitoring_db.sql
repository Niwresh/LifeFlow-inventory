-- Inventory Monitoring System database
CREATE DATABASE IF NOT EXISTS inventory_monitoring_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inventory_monitoring_db;

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    last_login DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
-- NOTE: the first admin (admin / admin123, from config/config.php) is created
-- automatically with a hashed password the first time login.php is opened.

CREATE TABLE IF NOT EXISTS supplies (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    description TEXT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 0,
    unit VARCHAR(20) NOT NULL DEFAULT 'pcs',
    min_stock INT UNSIGNED NOT NULL DEFAULT 10,
    supplier VARCHAR(150) NULL,
    cost DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name),
    INDEX idx_category (category),
    INDEX idx_quantity (quantity)
) ENGINE=InnoDB;
-- Status (In Stock / Low Stock / Out of Stock) is calculated automatically from quantity vs min_stock.

INSERT INTO supplies (name, category, description, quantity, unit, min_stock, supplier, cost) VALUES
('Bond Paper A4', 'Office Supplies', '80gsm, 500 sheets per ream', 120, 'ream', 30, 'Paper Plus Trading', 245.00),
('Ballpoint Pen (Blue)', 'Office Supplies', '0.5mm tip', 18, 'box', 20, 'Office Depot', 85.50),
('Stapler', 'Office Supplies', 'Standard size', 0, 'pcs', 5, 'Office Depot', 150.00),
('Printer Ink Black', 'Electronics', 'Compatible cartridge', 6, 'pcs', 8, 'TechSource', 520.00),
('USB Flash Drive 32GB', 'Electronics', NULL, 45, 'pcs', 10, 'TechSource', 260.00),
('Alcohol 70%', 'Cleaning', '500ml bottle', 60, 'bottle', 20, 'CleanCo', 75.00),
('Disinfectant Spray', 'Cleaning', NULL, 4, 'bottle', 12, 'CleanCo', 120.00),
('Trash Bags (Large)', 'Cleaning', '10 pcs per roll', 35, 'roll', 15, 'CleanCo', 55.00),
('Folder (Long)', 'Office Supplies', 'Manila, pack of 100', 0, 'pack', 3, 'Paper Plus Trading', 310.00),
('Whiteboard Marker', 'Office Supplies', 'Assorted colors', 25, 'box', 10, 'Office Depot', 140.00);
