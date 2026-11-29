<?php
require_once __DIR__ . '/connect.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    header('Location: Product_Brand_view.php');
    exit();
}

$pb_id = isset($_POST['pb_id']) ? (int)$_POST['pb_id'] : 0;
if ($pb_id <= 0) {
    header('Location: Product_Brand_view.php');
    exit();
}

if (has_referencing_products($cn, 'pb_id', $pb_id)) {
    header('Location: Product_Brand_view.php?error=' . urlencode('Cannot delete this brand because products are still assigned to it.'));
    exit();
}

$stmt = mysqli_prepare($cn, 'DELETE FROM product_brand WHERE pb_id = ?');
mysqli_stmt_bind_param($stmt, 'i', $pb_id);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($ok) {
    header('Location: Product_Brand_view.php?msg=deleted');
    exit();
}

header('Location: Product_Brand_view.php?error=' . urlencode('Unable to delete brand.'));
exit();
