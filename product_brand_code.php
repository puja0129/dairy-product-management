<?php
require_once __DIR__ . '/connect.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    header('Location: Product_Brand.php');
    exit();
}

$pb_name = trim((string)($_POST['pb_name'] ?? ''));
$pb_description = trim((string)($_POST['pb_description'] ?? ''));

if ($pb_name === '' || $pb_description === '') {
    header('Location: Product_Brand.php?error=' . urlencode('Brand name and description are required.'));
    exit();
}

if (str_len($pb_name) > 50 || str_len($pb_description) > 2000) {
    header('Location: Product_Brand.php?error=' . urlencode('Brand name (max 50) or description (max 2000) is too long.'));
    exit();
}

$upload = handle_image_upload('pb_logo', '', true);
if ($upload['error'] !== null) {
    header('Location: Product_Brand.php?error=' . urlencode($upload['error']));
    exit();
}

$pb_logo = $upload['path'];
$stmt = mysqli_prepare($cn, 'INSERT INTO product_brand (pb_name, pb_description, pb_logo) VALUES (?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'sss', $pb_name, $pb_description, $pb_logo);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($ok) {
    header('Location: Product_Brand_view.php?msg=saved');
    exit();
}

header('Location: Product_Brand.php?error=' . urlencode('Unable to save brand.'));
exit();
