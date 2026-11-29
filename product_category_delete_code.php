<?php
require_once __DIR__ . '/connect.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    header('Location: product_category_view.php');
    exit();
}

$pc_id = isset($_POST['pc_id']) ? (int)$_POST['pc_id'] : 0;
if ($pc_id <= 0) {
    header('Location: product_category_view.php');
    exit();
}

if (has_referencing_products($cn, 'pc_id', $pc_id)) {
    header('Location: product_category_view.php?error=' . urlencode('Cannot delete this category because products are still assigned to it.'));
    exit();
}

$stmt = mysqli_prepare($cn, 'DELETE FROM product_category WHERE pc_id = ?');
mysqli_stmt_bind_param($stmt, 'i', $pc_id);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($ok) {
    header('Location: product_category_view.php?msg=deleted');
    exit();
}

header('Location: product_category_view.php?error=' . urlencode('Unable to delete category.'));
exit();
