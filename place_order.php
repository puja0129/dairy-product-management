<?php
require_once __DIR__ . '/connect.php';
$currentUser = require_user($cn);
$user_id = (int)$currentUser['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    header('Location: cart_view.php');
    exit();
}

// Verify single-use checkout nonce to prevent duplicate order submission
$submittedNonce = (string)($_POST['checkout_nonce'] ?? '');
$sessionNonce = (string)($_SESSION['checkout_nonce'] ?? '');
if ($sessionNonce === '' || $submittedNonce === '' || !hash_equals($sessionNonce, $submittedNonce)) {
    header('Location: cart_view.php?error=' . urlencode('Your checkout session expired or was already submitted. Please review your cart.'));
    exit();
}

// Validate delivery fields (fall back to stored customer profile only if omitted)
$deliveryInput = [
    'user_address' => $_POST['user_address'] ?? ($currentUser['user_address'] ?? ''),
    'user_city' => $_POST['user_city'] ?? ($currentUser['user_city'] ?? ''),
    'user_pincode' => $_POST['user_pincode'] ?? ($currentUser['user_pincode'] ?? ''),
    'user_mobile' => $_POST['user_mobile'] ?? ($currentUser['user_mobile'] ?? ''),
];
$delivery = validate_delivery_payload($deliveryInput);
if ($delivery['error'] !== null) {
    $_SESSION['checkout_old'] = $deliveryInput;
    header('Location: payment.php?error=' . urlencode($delivery['error']));
    exit();
}
$delivData = $delivery['data'];

$payment_method = trim((string)($_POST['payment_method'] ?? 'UPI'));
if (!in_array($payment_method, ['UPI', 'Card', 'COD'], true)) {
    header('Location: payment.php?error=' . urlencode('Please select a valid payment method.'));
    exit();
}

$transaction_id = preg_replace('/[^A-Za-z0-9_-]/', '', (string)($_POST['transaction_id'] ?? ''));
if ($transaction_id === '') {
    $transaction_id = 'TXN' . random_int(100000, 999999);
}

$order_date = date('d/m/y');

// Verify cart has non-expired active products for this user
$cartStmt = mysqli_prepare(
    $cn,
    'SELECT c.cart_id, c.p_id, c.order_qty, p.p_name, p.p_expdate, CAST(p.p_price AS UNSIGNED) AS unit_price
     FROM cart_master c
     INNER JOIN product_master p ON c.p_id = p.p_id
     WHERE c.user_id = ?
     ORDER BY c.cart_id ASC'
);
mysqli_stmt_bind_param($cartStmt, 'i', $user_id);
mysqli_stmt_execute($cartStmt);
$cartRes = mysqli_stmt_get_result($cartStmt);
$items = [];
$grandTotal = 0;
$hasExpired = false;
while ($cartRes && ($r = mysqli_fetch_assoc($cartRes))) {
    if (!is_product_available($cn, $r)) {
        $hasExpired = true;
        continue;
    }
    $qty = (int)$r['order_qty'];
    $unitPrice = (int)$r['unit_price'];
    if ($qty > 0 && $unitPrice > 0) {
        $lineTotal = $qty * $unitPrice;
        $r['line_total'] = $lineTotal;
        $items[] = $r;
        $grandTotal += $lineTotal;
    }
}
mysqli_stmt_close($cartStmt);

if ($hasExpired) {
    unset($_SESSION['checkout_nonce']);
    header('Location: cart_view.php?error=' . urlencode('Order blocked: expired products cannot be purchased. Please remove them from your cart.'));
    exit();
}

if (empty($items) || $grandTotal <= 0) {
    unset($_SESSION['checkout_nonce']);
    header('Location: cart_view.php?error=' . urlencode('Your cart is empty.'));
    exit();
}

mysqli_begin_transaction($cn);
try {
    // Sync delivery info onto customer profile if updated during checkout
    $updUser = mysqli_prepare(
        $cn,
        'UPDATE user_master SET user_address = ?, user_city = ?, user_pincode = ?, user_mobile = ? WHERE user_id = ?'
    );
    if (!$updUser) {
        throw new RuntimeException('Customer update prepare failed');
    }
    mysqli_stmt_bind_param(
        $updUser,
        'ssssi',
        $delivData['user_address'],
        $delivData['user_city'],
        $delivData['user_pincode'],
        $delivData['user_mobile'],
        $user_id
    );
    if (!mysqli_stmt_execute($updUser)) {
        throw new RuntimeException('Customer update failed');
    }
    mysqli_stmt_close($updUser);

    $insStmt = mysqli_prepare(
        $cn,
        'INSERT INTO order_master (user_id, p_id, order_qty, total_amount, order_date) VALUES (?, ?, ?, ?, ?)'
    );
    if (!$insStmt) {
        throw new RuntimeException('Order insert prepare failed');
    }

    $createdOrderIds = [];
    foreach ($items as $it) {
        $pid = (int)$it['p_id'];
        $qtyStr = (string)(int)$it['order_qty'];
        $amtStr = (string)(int)$it['line_total'];
        mysqli_stmt_bind_param($insStmt, 'iisss', $user_id, $pid, $qtyStr, $amtStr, $order_date);
        if (!mysqli_stmt_execute($insStmt)) {
            throw new RuntimeException('Order insert failed');
        }
        $createdOrderIds[] = (int)mysqli_insert_id($cn);
    }
    mysqli_stmt_close($insStmt);

    $delStmt = mysqli_prepare($cn, 'DELETE FROM cart_master WHERE user_id = ?');
    mysqli_stmt_bind_param($delStmt, 'i', $user_id);
    if (!mysqli_stmt_execute($delStmt)) {
        throw new RuntimeException('Cart clear failed');
    }
    mysqli_stmt_close($delStmt);

    mysqli_commit($cn);

    unset($_SESSION['checkout_nonce']);
    $_SESSION['last_order_summary'] = [
        'order_ids' => $createdOrderIds,
        'item_count' => count($items),
        'grand_total' => $grandTotal,
        'order_date' => $order_date,
        'payment_method' => $payment_method,
        'transaction_id' => $transaction_id,
        'delivery' => $delivData,
        'items' => $items,
    ];

    header('Location: thanks.php?type=order');
    exit();
} catch (Throwable $ex) {
    mysqli_rollback($cn);
    header('Location: cart_view.php?error=' . urlencode('Unable to place order. Please try again.'));
    exit();
}
