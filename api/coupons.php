<?php
require_once __DIR__ . '/../config/db.php';

$pdo = getDBConnection(true);

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

$code = strtoupper(trim($input['code'] ?? ($_GET['code'] ?? '')));
$subtotal = (float)($input['subtotal'] ?? ($_GET['subtotal'] ?? 0));

if (empty($code)) {
    sendJsonResponse(['status' => 'error', 'message' => 'Please provide a coupon code.'], 400);
}

// 1. Try DB lookup
if ($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND active = 1");
        $stmt->execute([$code]);
        $coupon = $stmt->fetch();

        if ($coupon) {
            if ($subtotal < (float)$coupon['min_spend']) {
                sendJsonResponse([
                    'status' => 'error',
                    'message' => 'Coupon ' . $code . ' requires a minimum order of $' . number_format($coupon['min_spend'], 2)
                ], 400);
            }

            $discountPercent = (int)$coupon['discount_percent'];
            $discountAmount = round(($subtotal * $discountPercent) / 100, 2);

            sendJsonResponse([
                'status' => 'success',
                'code' => $coupon['code'],
                'discount_percent' => $discountPercent,
                'discount_amount' => $discountAmount,
                'message' => "Coupon applied! Enjoy {$discountPercent}% off."
            ]);
        }
    } catch (PDOException $e) {
        // Fall back below
    }
}

// 2. Fallback promo codes
$couponsList = [
    'WELCOME10' => ['discount' => 10, 'min' => 50],
    'LUXURY20'  => ['discount' => 20, 'min' => 200],
    'VIP30'     => ['discount' => 30, 'min' => 500],
];

if (isset($couponsList[$code])) {
    $c = $couponsList[$code];
    if ($subtotal < $c['min']) {
        sendJsonResponse([
            'status' => 'error',
            'message' => "Coupon {$code} requires a minimum order of \${$c['min']}.00"
        ], 400);
    }

    $discountAmount = round(($subtotal * $c['discount']) / 100, 2);
    sendJsonResponse([
        'status' => 'success',
        'code' => $code,
        'discount_percent' => $c['discount'],
        'discount_amount' => $discountAmount,
        'message' => "Coupon applied! Enjoy {$c['discount']}% off your order."
    ]);
}

sendJsonResponse([
    'status' => 'error',
    'message' => 'Invalid or expired coupon code. Try WELCOME10 or LUXURY20.'
], 404);
