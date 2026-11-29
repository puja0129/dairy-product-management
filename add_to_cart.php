<?php
require_once __DIR__ . '/connect.php';
$currentUser = require_user($cn);
$user_id = (int)$currentUser['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: r_home.php');
    exit();
}

if (!verify_csrf()) {
    header('Location: r_home.php');
    exit();
}

$p_id = isset($_POST['p_id']) ? (int)$_POST['p_id'] : 0;
$order_qty = isset($_POST['order_qty']) ? (int)$_POST['order_qty'] : 0;

if ($p_id <= 0) {
    header('Location: r_home.php');
    exit();
}

if ($order_qty < 1 || $order_qty > 1000) {
    header('Location: r_view_product_detail.php?p_id=' . $p_id . '&error=' . urlencode('Please enter a quantity between 1 and 1000.'));
    exit();
}

// Look up authoritative product price and expiry date from DB
$stmt = mysqli_prepare($cn, 'SELECT p_price, p_expdate FROM product_master WHERE p_id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $p_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$product = $res ? mysqli_fetch_assoc($res) : null;
mysqli_stmt_close($stmt);

if (!$product) {
    header('Location: r_home.php');
    exit();
}

if (!is_product_available($cn, $product)) {
    header('Location: r_view_product_detail.php?p_id=' . $p_id . '&error=' . urlencode('This product has expired and cannot be added to your cart.'));
    exit();
}

$unitPrice = (int)$product['p_price'];

// Merge into existing cart item(s) for same user + product if present
$checkStmt = mysqli_prepare($cn, 'SELECT cart_id, order_qty FROM cart_master WHERE user_id = ? AND p_id = ? ORDER BY cart_id ASC');
mysqli_stmt_bind_param($checkStmt, 'ii', $user_id, $p_id);
mysqli_stmt_execute($checkStmt);
$checkRes = mysqli_stmt_get_result($checkStmt);
$existingRows = [];
while ($checkRes && ($r = mysqli_fetch_assoc($checkRes))) {
    $existingRows[] = $r;
}
mysqli_stmt_close($checkStmt);

if (!empty($existingRows)) {
    $existingQtySum = 0;
    foreach ($existingRows as $er) {
        $existingQtySum += (int)$er['order_qty'];
    }
    $newQty = $existingQtySum + $order_qty;
    if ($newQty > 1000) {
        header('Location: r_view_product_detail.php?p_id=' . $p_id . '&error=' . urlencode('Total cart quantity for a single product cannot exceed 1000.'));
        exit();
    }
    $newTotal = $newQty * $unitPrice;
    $primaryCartId = (int)$existingRows[0]['cart_id'];
    $updStmt = mysqli_prepare($cn, 'UPDATE cart_master SET order_qty = ?, total_amount = ? WHERE cart_id = ? AND user_id = ?');
    mysqli_stmt_bind_param($updStmt, 'iiii', $newQty, $newTotal, $primaryCartId, $user_id);
    $ok = mysqli_stmt_execute($updStmt);
    mysqli_stmt_close($updStmt);

    if ($ok && count($existingRows) > 1) {
        $dedupStmt = mysqli_prepare($cn, 'DELETE FROM cart_master WHERE user_id = ? AND p_id = ? AND cart_id <> ?');
        if ($dedupStmt) {
            mysqli_stmt_bind_param($dedupStmt, 'iii', $user_id, $p_id, $primaryCartId);
            mysqli_stmt_execute($dedupStmt);
            mysqli_stmt_close($dedupStmt);
        }
    }
} else {
    $total_amount = $order_qty * $unitPrice;
    $insStmt = mysqli_prepare($cn, 'INSERT INTO cart_master (user_id, p_id, order_qty, total_amount) VALUES (?, ?, ?, ?)');
    mysqli_stmt_bind_param($insStmt, 'iiii', $user_id, $p_id, $order_qty, $total_amount);
    $ok = mysqli_stmt_execute($insStmt);
    mysqli_stmt_close($insStmt);
}

if ($ok) {
    header('Location: cart_view.php');
    exit();
}

header('Location: r_view_product_detail.php?p_id=' . $p_id . '&error=' . urlencode('Unable to add product to cart. Please try again.'));
exit();
