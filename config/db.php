<?php
/**
 * Database Configuration & PDO Connection
 * Configured for standard XAMPP (MySQL/MariaDB on localhost:3306, user: root, password: "")
 * Automatically creates database, tables, and initial seed data when XAMPP MySQL is running.
 */

if (!headers_sent()) {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
}

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$db_host = '127.0.0.1';
$db_port = '3306';
$db_name = 'ecommerce_store';
$db_user = 'root';
$db_pass = '';
$db_last_error = null;

function ensureDatabaseSchema(PDO $pdo) {
    // Create tables safely if they do not exist (preserves existing data)
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `categories` (
          `id` INT AUTO_INCREMENT PRIMARY KEY,
          `name` VARCHAR(100) NOT NULL,
          `slug` VARCHAR(120) NOT NULL UNIQUE,
          `description` TEXT NULL,
          `image_url` VARCHAR(500) NULL,
          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `products` (
          `id` INT AUTO_INCREMENT PRIMARY KEY,
          `category_id` INT NOT NULL,
          `name` VARCHAR(255) NOT NULL,
          `slug` VARCHAR(280) NOT NULL UNIQUE,
          `tagline` VARCHAR(255) DEFAULT '',
          `description` TEXT NOT NULL,
          `price` DECIMAL(10,2) NOT NULL,
          `original_price` DECIMAL(10,2) NULL,
          `stock` INT NOT NULL DEFAULT 50,
          `rating` DECIMAL(2,1) DEFAULT 4.8,
          `reviews_count` INT DEFAULT 12,
          `image_url` VARCHAR(1000) NOT NULL,
          `is_featured` TINYINT(1) DEFAULT 0,
          `is_trending` TINYINT(1) DEFAULT 0,
          `badge` VARCHAR(50) DEFAULT 'New Arrival',
          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `coupons` (
          `id` INT AUTO_INCREMENT PRIMARY KEY,
          `code` VARCHAR(50) NOT NULL UNIQUE,
          `discount_percent` INT NOT NULL DEFAULT 10,
          `min_spend` DECIMAL(10,2) DEFAULT 0.00,
          `active` TINYINT(1) DEFAULT 1,
          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `orders` (
          `id` INT AUTO_INCREMENT PRIMARY KEY,
          `order_number` VARCHAR(50) NOT NULL UNIQUE,
          `customer_name` VARCHAR(150) NOT NULL,
          `customer_email` VARCHAR(150) NOT NULL,
          `customer_phone` VARCHAR(50) NOT NULL,
          `shipping_address` TEXT NOT NULL,
          `city` VARCHAR(100) NOT NULL,
          `postal_code` VARCHAR(30) NOT NULL,
          `subtotal` DECIMAL(10,2) NOT NULL,
          `discount_amount` DECIMAL(10,2) DEFAULT 0.00,
          `shipping_fee` DECIMAL(10,2) DEFAULT 0.00,
          `total_amount` DECIMAL(10,2) NOT NULL,
          `coupon_code` VARCHAR(50) NULL,
          `payment_method` VARCHAR(50) DEFAULT 'Card',
          `payment_status` VARCHAR(50) DEFAULT 'Paid',
          `order_status` VARCHAR(50) DEFAULT 'Processing',
          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `order_items` (
          `id` INT AUTO_INCREMENT PRIMARY KEY,
          `order_id` INT NOT NULL,
          `product_id` INT NOT NULL,
          `product_name` VARCHAR(255) NOT NULL,
          `price` DECIMAL(10,2) NOT NULL,
          `quantity` INT NOT NULL,
          `total_price` DECIMAL(10,2) NOT NULL,
          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `reviews` (
          `id` INT AUTO_INCREMENT PRIMARY KEY,
          `product_id` INT NOT NULL,
          `author` VARCHAR(100) NOT NULL,
          `rating` INT NOT NULL DEFAULT 5,
          `comment` TEXT NOT NULL,
          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    // Auto-seed catalog once if categories table is empty
    $catCount = (int)$pdo->query("SELECT COUNT(*) FROM `categories`")->fetchColumn();
    if ($catCount === 0) {
        $seedPath = __DIR__ . '/../database/seed.sql';
        if (file_exists($seedPath)) {
            $seedSql = file_get_contents($seedPath);
            $pdo->exec($seedSql);
        }
    }
}

function getDBConnection($autoCreate = true) {
    global $db_host, $db_port, $db_name, $db_user, $db_pass, $db_last_error;

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        if ($autoCreate) {
            $dsnNoDb = "mysql:host={$db_host};port={$db_port};charset=utf8mb4";
            $pdoNoDb = new PDO($dsnNoDb, $db_user, $db_pass, $options);
            $pdoNoDb->exec("CREATE DATABASE IF NOT EXISTS `{$db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        }

        $dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset=utf8mb4";
        $pdo = new PDO($dsn, $db_user, $db_pass, $options);

        if ($autoCreate) {
            ensureDatabaseSchema($pdo);
        }

        $db_last_error = null;
        return $pdo;
    } catch (PDOException $e) {
        $db_last_error = $e->getMessage();
        return null;
    }
}

function sendJsonResponse($data, $statusCode = 200) {
    if (!headers_sent()) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit();
}
