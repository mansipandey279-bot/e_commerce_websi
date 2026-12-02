<?php
require_once __DIR__ . '/../config/db.php';

$pdo = getDBConnection(true);

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

if (empty($input['customer_name']) || empty($input['customer_email']) || empty($input['shipping_address']) || empty($input['items'])) {
    sendJsonResponse([
        'status' => 'error',
        'message' => 'Please provide customer name, email, shipping address, and at least one item.'
    ], 400);
}

$items = $input['items'];
if (!is_array($items) || count($items) === 0) {
    sendJsonResponse(['status' => 'error', 'message' => 'Your shopping bag is empty.'], 400);
}

$customerName = trim($input['customer_name']);
$customerEmail = trim($input['customer_email']);
$customerPhone = trim($input['customer_phone'] ?? '');
$shippingAddress = trim($input['shipping_address']);
$city = trim($input['city'] ?? 'Metropolis');
$postalCode = trim($input['postal_code'] ?? '10001');
$couponCode = strtoupper(trim($input['coupon_code'] ?? ''));
$paymentMethod = trim($input['payment_method'] ?? 'Credit Card');
$requestedOrderNumber = strtoupper(trim($input['order_number'] ?? ''));

// Compute subtotal
$subtotal = 0.00;
$processedItems = [];

foreach ($items as $item) {
    $price = (float)($item['price'] ?? 0);
    $qty = max(1, (int)($item['quantity'] ?? 1));
    $lineTotal = round($price * $qty, 2);
    $subtotal += $lineTotal;

    $processedItems[] = [
        'product_id' => (int)($item['id'] ?? $item['product_id'] ?? 0),
        'product_name' => $item['name'] ?? $item['product_name'] ?? 'Luxury Item',
        'price' => $price,
        'quantity' => $qty,
        'total_price' => $lineTotal
    ];
}
$subtotal = round($subtotal, 2);

// Shipping rule: Free over $150, else $15
$shippingFee = ($subtotal >= 150) ? 0.00 : 15.00;

// Coupon discount: check live MySQL coupons table first, then fallback list
$discountAmount = 0.00;
if (!empty($couponCode)) {
    $couponApplied = false;
    if ($pdo) {
        try {
            $cStmt = $pdo->prepare("SELECT discount_percent, min_spend FROM coupons WHERE code = ? AND active = 1");
            $cStmt->execute([$couponCode]);
            $couponRow = $cStmt->fetch();
            if ($couponRow) {
                $couponApplied = true;
                if ($subtotal >= (float)$couponRow['min_spend']) {
                    $discountAmount = round($subtotal * ((int)$couponRow['discount_percent'] / 100), 2);
                }
            }
        } catch (PDOException $e) {
            // Fall back below
        }
    }

    if (!$couponApplied) {
        if ($couponCode === 'WELCOME10' && $subtotal >= 50) {
            $discountAmount = round($subtotal * 0.10, 2);
        } elseif ($couponCode === 'LUXURY20' && $subtotal >= 200) {
            $discountAmount = round($subtotal * 0.20, 2);
        } elseif ($couponCode === 'VIP30' && $subtotal >= 500) {
            $discountAmount = round($subtotal * 0.30, 2);
        }
    }
}

$totalAmount = round(max(0, $subtotal - $discountAmount + $shippingFee), 2);
$orderNumber = $requestedOrderNumber !== ''
    ? preg_replace('/[^A-Z0-9-]/', '', $requestedOrderNumber)
    : 'AUR-' . strtoupper(substr(uniqid(), -6)) . '-' . rand(10, 99);

$dbError = $db_last_error;

if ($pdo) {
    try {
        // Idempotent check when syncing offline pending orders
        if ($requestedOrderNumber !== '') {
            $existingStmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ?");
            $existingStmt->execute([$orderNumber]);
            $existingOrder = $existingStmt->fetch();
            if ($existingOrder) {
                $iStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
                $iStmt->execute([$existingOrder['id']]);
                $existingOrder['items'] = $iStmt->fetchAll();
                $existingOrder['status'] = 'success';
                $existingOrder['source'] = 'mysql';
                $existingOrder['message'] = 'Order already synced in MySQL database.';
                sendJsonResponse($existingOrder, 200);
            }
        }

        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            INSERT INTO orders 
            (order_number, customer_name, customer_email, customer_phone, shipping_address, city, postal_code, subtotal, discount_amount, shipping_fee, total_amount, coupon_code, payment_method, payment_status, order_status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Paid', 'Confirmed')
        ");
        $stmt->execute([
            $orderNumber,
            $customerName,
            $customerEmail,
            $customerPhone,
            $shippingAddress,
            $city,
            $postalCode,
            $subtotal,
            $discountAmount,
            $shippingFee,
            $totalAmount,
            $couponCode ?: null,
            $paymentMethod
        ]);

        $orderId = (int)$pdo->lastInsertId();

        $itemStmt = $pdo->prepare("
            INSERT INTO order_items (order_id, product_id, product_name, price, quantity, total_price)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stockStmt = $pdo->prepare("UPDATE products SET stock = GREATEST(0, stock - ?) WHERE id = ?");

        foreach ($processedItems as $pItem) {
            $itemStmt->execute([
                $orderId,
                $pItem['product_id'],
                $pItem['product_name'],
                $pItem['price'],
                $pItem['quantity'],
                $pItem['total_price']
            ]);

            if ($pItem['product_id'] > 0) {
                $stockStmt->execute([$pItem['quantity'], $pItem['product_id']]);
            }
        }

        $pdo->commit();

        sendJsonResponse([
            'status' => 'success',
            'source' => 'mysql',
            'order_id' => $orderId,
            'order_number' => $orderNumber,
            'customer_name' => $customerName,
            'customer_email' => $customerEmail,
            'customer_phone' => $customerPhone,
            'shipping_address' => $shippingAddress,
            'city' => $city,
            'postal_code' => $postalCode,
            'coupon_code' => $couponCode ?: null,
            'payment_method' => $paymentMethod,
            'payment_status' => 'Paid',
            'order_status' => 'Confirmed',
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'shipping_fee' => $shippingFee,
            'total_amount' => $totalAmount,
            'items' => $processedItems,
            'created_at' => date('Y-m-d H:i:s'),
            'message' => 'Order successfully placed and saved into XAMPP MySQL database!'
        ], 201);
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $dbError = $e->getMessage();
    }
}

// Fallback order receipt (when MySQL is not running yet)
sendJsonResponse([
    'status' => 'success',
    'source' => 'local_receipt',
    'order_id' => rand(100, 999),
    'order_number' => $orderNumber,
    'customer_name' => $customerName,
    'customer_email' => $customerEmail,
    'customer_phone' => $customerPhone,
    'shipping_address' => $shippingAddress,
    'city' => $city,
    'postal_code' => $postalCode,
    'coupon_code' => $couponCode ?: null,
    'payment_method' => $paymentMethod,
    'payment_status' => 'Paid',
    'order_status' => 'Pending Sync',
    'subtotal' => $subtotal,
    'discount_amount' => $discountAmount,
    'shipping_fee' => $shippingFee,
    'total_amount' => $totalAmount,
    'items' => $processedItems,
    'created_at' => date('Y-m-d H:i:s'),
    'db_error' => $dbError,
    'note' => 'Order saved locally because XAMPP MySQL is offline. Start MySQL in XAMPP and it will auto-sync.'
], 201);
