<?php
require_once __DIR__ . '/connect.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    header('Location: order_master_view.php');
    exit();
}

$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
if ($order_id > 0) {
    $stmt = mysqli_prepare($cn, 'DELETE FROM order_master WHERE order_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $order_id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    if ($ok) {
        header('Location: order_master_view.php?msg=deleted');
        exit();
    }
    header('Location: order_master_view.php?error=' . urlencode('Unable to delete order.'));
    exit();
}

header('Location: order_master_view.php');
exit();
