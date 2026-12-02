<?php
require_once __DIR__ . '/../config/db.php';

$pdo = getDBConnection(true);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Update order status (used by Admin Concierge)
if ($method === 'POST' || $method === 'PATCH' || $method === 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        $input = $_POST;
    }

    $orderId = (int)($input['order_id'] ?? 0);
    $newStatus = trim($input['order_status'] ?? '');
    $allowed = ['Confirmed', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];

    if ($orderId <= 0 || !in_array($newStatus, $allowed, true)) {
        sendJsonResponse(['status' => 'error', 'message' => 'Valid order_id and order_status are required.'], 400);
    }

    if (!$pdo) {
        sendJsonResponse(['status' => 'error', 'message' => 'XAMPP MySQL is not connected.'], 500);
    }

    try {
        $stmt = $pdo->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
        $stmt->execute([$newStatus, $orderId]);
        sendJsonResponse([
            'status' => 'success',
            'order_id' => $orderId,
            'order_status' => $newStatus,
            'message' => 'Order status updated in MySQL.'
        ]);
    } catch (PDOException $e) {
        sendJsonResponse(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}

$orderNumber = $_GET['order_number'] ?? null;

if ($orderNumber) {
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ?");
            $stmt->execute([$orderNumber]);
            $order = $stmt->fetch();

            if ($order) {
                $itemStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
                $itemStmt->execute([$order['id']]);
                $order['items'] = $itemStmt->fetchAll();
                $order['source'] = 'mysql';

                sendJsonResponse(['status' => 'success', 'source' => 'mysql', 'data' => $order]);
            }
        } catch (PDOException $e) {
            // fall through
        }
    }

    sendJsonResponse(['status' => 'error', 'message' => 'Order not found in database.'], 404);
}

// List all orders (for admin view)
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 50");
        $orders = $stmt->fetchAll();

        foreach ($orders as &$ord) {
            $iStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
            $iStmt->execute([$ord['id']]);
            $ord['items'] = $iStmt->fetchAll();
        }

        sendJsonResponse(['status' => 'success', 'source' => 'mysql', 'data' => $orders]);
    } catch (PDOException $e) {
        sendJsonResponse(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}

sendJsonResponse([
    'status' => 'fallback',
    'message' => 'XAMPP MySQL database not connected yet. Start MySQL in XAMPP Control Panel.',
    'data' => []
]);
