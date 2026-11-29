<?php
require_once __DIR__ . '/connect.php';
$currentUser = require_user($cn);
$user_id = (int)$currentUser['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    header('Location: cart_view.php');
    exit();
}

$cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;
if ($cart_id > 0) {
    $stmt = mysqli_prepare($cn, 'DELETE FROM cart_master WHERE cart_id = ? AND user_id = ?');
    mysqli_stmt_bind_param($stmt, 'ii', $cart_id, $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: cart_view.php?msg=removed');
    exit();
}

header('Location: cart_view.php');
exit();
