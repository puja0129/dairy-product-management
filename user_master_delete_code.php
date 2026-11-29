<?php
require_once __DIR__ . '/connect.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    header('Location: user_master_view.php');
    exit();
}

$user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
if ($user_id > 0) {
    mysqli_begin_transaction($cn);
    try {
        $cartStmt = mysqli_prepare($cn, 'DELETE FROM cart_master WHERE user_id = ?');
        mysqli_stmt_bind_param($cartStmt, 'i', $user_id);
        mysqli_stmt_execute($cartStmt);
        mysqli_stmt_close($cartStmt);

        $stmt = mysqli_prepare($cn, 'DELETE FROM user_master WHERE user_id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        mysqli_commit($cn);
        header('Location: user_master_view.php?msg=deleted');
        exit();
    } catch (Throwable $ex) {
        mysqli_rollback($cn);
        header('Location: user_master_view.php?error=' . urlencode('Unable to delete user.'));
        exit();
    }
}

header('Location: user_master_view.php');
exit();
