<?php
require_once __DIR__ . '/connect.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    header('Location: product_master_view.php');
    exit();
}

$p_id = isset($_POST['p_id']) ? (int)$_POST['p_id'] : 0;
if ($p_id > 0) {
    if (has_referencing_orders($cn, $p_id)) {
        header('Location: product_master_view.php?error=' . urlencode('Cannot delete this product because historical orders reference it.'));
        exit();
    }

    mysqli_begin_transaction($cn);
    try {
        $cartStmt = mysqli_prepare($cn, 'DELETE FROM cart_master WHERE p_id = ?');
        mysqli_stmt_bind_param($cartStmt, 'i', $p_id);
        mysqli_stmt_execute($cartStmt);
        mysqli_stmt_close($cartStmt);

        $stmt = mysqli_prepare($cn, 'DELETE FROM product_master WHERE p_id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $p_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        mysqli_commit($cn);
        header('Location: product_master_view.php?msg=deleted');
        exit();
    } catch (Throwable $ex) {
        mysqli_rollback($cn);
        header('Location: product_master_view.php?error=' . urlencode('Unable to delete product.'));
        exit();
    }
}

header('Location: product_master_view.php');
exit();
