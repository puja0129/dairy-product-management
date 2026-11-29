<?php
require_once __DIR__ . '/connect.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    header('Location: Product_Brand_view.php');
    exit();
}

$pb_id = isset($_POST['pb_id']) ? (int)$_POST['pb_id'] : 0;
$pb_name = trim((string)($_POST['pb_name'] ?? ''));
$pb_description = trim((string)($_POST['pb_description'] ?? ''));

if ($pb_id <= 0 || $pb_name === '' || $pb_description === '') {
    header('Location: product_brand_edit.php?pb_id=' . $pb_id . '&error=' . urlencode('Brand name and description are required.'));
    exit();
}

if (str_len($pb_name) > 50 || str_len($pb_description) > 2000) {
    header('Location: product_brand_edit.php?pb_id=' . $pb_id . '&error=' . urlencode('Brand name (max 50) or description (max 2000) is too long.'));
    exit();
}

$stmtExisting = mysqli_prepare($cn, 'SELECT pb_logo FROM product_brand WHERE pb_id = ? LIMIT 1');
mysqli_stmt_bind_param($stmtExisting, 'i', $pb_id);
mysqli_stmt_execute($stmtExisting);
$resExisting = mysqli_stmt_get_result($stmtExisting);
$existing = $resExisting ? mysqli_fetch_assoc($resExisting) : null;
mysqli_stmt_close($stmtExisting);

if (!$existing) {
    header('Location: Product_Brand_view.php');
    exit();
}

$upload = handle_image_upload('pb_logo', (string)$existing['pb_logo'], false);
if ($upload['error'] !== null) {
    header('Location: product_brand_edit.php?pb_id=' . $pb_id . '&error=' . urlencode($upload['error']));
    exit();
}

$pb_logo = $upload['path'];
$stmt = mysqli_prepare($cn, 'UPDATE product_brand SET pb_name = ?, pb_description = ?, pb_logo = ? WHERE pb_id = ?');
mysqli_stmt_bind_param($stmt, 'sssi', $pb_name, $pb_description, $pb_logo, $pb_id);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($ok) {
    header('Location: Product_Brand_view.php?msg=updated');
    exit();
}

header('Location: product_brand_edit.php?pb_id=' . $pb_id . '&error=' . urlencode('Unable to update brand.'));
exit();
