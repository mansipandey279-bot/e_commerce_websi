<?php
require_once __DIR__ . '/../config/db.php';

if (!headers_sent()) {
    header('Content-Type: application/json; charset=utf-8');
}

try {
    // 1. Connect without selecting DB first to create it
    $dsnNoDb = "mysql:host={$db_host};port={$db_port};charset=utf8mb4";
    $pdo = new PDO($dsnNoDb, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$db_name}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$db_name}`");

    // 2. Read and run schema.sql
    $schemaPath = __DIR__ . '/../database/schema.sql';
    if (!file_exists($schemaPath)) {
        throw new Exception("schema.sql not found at $schemaPath");
    }
    $schemaSql = file_get_contents($schemaPath);
    $pdo->exec($schemaSql);

    // 3. Read and run seed.sql
    $seedPath = __DIR__ . '/../database/seed.sql';
    if (!file_exists($seedPath)) {
        throw new Exception("seed.sql not found at $seedPath");
    }
    $seedSql = file_get_contents($seedPath);
    $pdo->exec($seedSql);

    // 4. Verify counts
    $prodCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $catCount = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();

    $response = [
        'status' => 'success',
        'message' => 'Database initialized and seeded successfully for XAMPP!',
        'database' => $db_name,
        'categories_created' => (int)$catCount,
        'products_created' => (int)$prodCount,
        'timestamp' => date('c')
    ];

    if (isset($_GET['format']) && $_GET['format'] === 'html') {
        header('Content-Type: text/html; charset=utf-8');
        echo "<!DOCTYPE html><html><head><title>DB Setup Complete</title>";
        echo "<style>body{font-family:'Segoe UI',sans-serif;background:#fbfaf8;color:#222;padding:40px;text-align:center;}";
        echo ".card{background:#fff;max-width:550px;margin:auto;padding:30px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.05);border:1px solid #eee;}";
        echo "h1{color:#111;font-size:24px;margin-bottom:10px;} .badge{background:#e8f5e9;color:#2e7d32;padding:6px 14px;border-radius:20px;font-size:14px;font-weight:600;}";
        echo ".btn{display:inline-block;margin-top:20px;padding:12px 24px;background:#111;color:#fff;text-decoration:none;border-radius:6px;font-weight:500;}";
        echo "</style></head><body>";
        echo "<div class='card'>";
        echo "<span class='badge'>✓ Success</span>";
        echo "<h1>Database Initialized</h1>";
        echo "<p>Database <strong>{$db_name}</strong> created and populated.</p>";
        echo "<p>Categories: <strong>{$catCount}</strong> | Products: <strong>{$prodCount}</strong></p>";
        echo "<a href='../index.html' class='btn'>Go to Storefront &rarr;</a>";
        echo "</div></body></html>";
        exit;
    }

    sendJsonResponse($response);
} catch (Exception $e) {
    sendJsonResponse([
        'status' => 'error',
        'message' => $e->getMessage(),
        'hint' => 'Make sure XAMPP MySQL service is running on 127.0.0.1:3306 with user root and blank password.'
    ], 500);
}
