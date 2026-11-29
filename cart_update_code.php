<?php
require_once __DIR__ . '/connect.php';
$currentUser = require_user($cn);
$user_id = (int)$currentUser['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    header('Location: cart_view.php');
    exit();
}

$cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;
$order_qty = isset($_POST['order_qty']) ? (int)$_POST['order_qty'] : 0;

if ($cart_id <= 0) {
    header('Location: cart_view.php');
    exit();
}

if ($order_qty < 1 || $order_qty > 1000) {
    header('Location: cart_view.php?error=' . urlencode('Quantity must be between 1 and 1000.'));
    exit();
}

// Verify cart item belongs to this user and fetch authoritative product price and expiry date
$stmt = mysqli_prepare(
    $cn,
    'SELECT p.p_price, p.p_expdate
     FROM cart_master c
     INNER JOIN product_master p ON c.p_id = p.p_id
     WHERE c.cart_id = ? AND c.user_id = ?
     LIMIT 1'
);
mysqli_stmt_bind_param($stmt, 'ii', $cart_id, $user_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$item = $res ? mysqli_fetch_assoc($res) : null;
mysqli_stmt_close($stmt);

if (!$item) {
    header('Location: cart_view.php?error=' . urlencode('Cart item not found.'));
    exit();
}

if (!is_product_available($cn, $item)) {
    header('Location: cart_view.php?error=' . urlencode('Expired products cannot be updated. Please remove expired items from your cart.'));
    exit();
}

$newTotal = $order_qty * (int)$item['p_price'];
$updStmt = mysqli_prepare($cn, 'UPDATE cart_master SET order_qty = ?, total_amount = ? WHERE cart_id = ? AND user_id = ?');
mysqli_stmt_bind_param($updStmt, 'iiii', $order_qty, $newTotal, $cart_id, $user_id);
$ok = mysqli_stmt_execute($updStmt);
mysqli_stmt_close($updStmt);

if ($ok) {
    header('Location: cart_view.php?msg=updated');
    exit();
}

header('Location: cart_view.php?error=' . urlencode('Unable to update cart quantity.'));
exit();
