<?php
require_once __DIR__ . '/../config/db.php';

if (!headers_sent()) {
    header('Content-Type: application/json; charset=utf-8');
}

$pdo = getDBConnection(true);

if ($pdo) {
    try {
        $prodCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
        $catCount = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
        $orderCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();

        sendJsonResponse([
            'status' => 'connected',
            'php_version' => PHP_VERSION,
            'database' => $db_name,
            'host' => $db_host,
            'counts' => [
                'products' => (int)$prodCount,
                'categories' => (int)$catCount,
                'orders' => (int)$orderCount
            ],
            'needs_seeding' => ($prodCount == 0)
        ]);
    } catch (PDOException $e) {
        sendJsonResponse([
            'status' => 'connected_no_tables',
            'message' => 'MySQL connected, but database tables are not initialized yet.',
            'error' => $e->getMessage(),
            'setup_url' => 'api/setup_db.php'
        ]);
    }
} else {
    sendJsonResponse([
        'status' => 'disconnected',
        'message' => 'Cannot connect to MySQL server on ' . $db_host . ':' . $db_port . '. Please start Apache & MySQL in XAMPP Control Panel.',
        'php_version' => PHP_VERSION
    ], 200); // 200 so frontend can parse and display helpful notification
}
