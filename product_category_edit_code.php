<?php
require_once __DIR__ . '/connect.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    header('Location: product_category_view.php');
    exit();
}

$pc_id = isset($_POST['pc_id']) ? (int)$_POST['pc_id'] : 0;
$pc_name = trim((string)($_POST['pc_name'] ?? ''));
$pc_description = trim((string)($_POST['pc_description'] ?? ''));

if ($pc_id <= 0 || $pc_name === '' || $pc_description === '') {
    header('Location: product_category_edit.php?pc_id=' . $pc_id . '&error=' . urlencode('Category name and description are required.'));
    exit();
}

if (str_len($pc_name) > 50 || str_len($pc_description) > 2000) {
    header('Location: product_category_edit.php?pc_id=' . $pc_id . '&error=' . urlencode('Category name (max 50) or description (max 2000) is too long.'));
    exit();
}

$stmt = mysqli_prepare($cn, 'UPDATE product_category SET pc_name = ?, pc_description = ? WHERE pc_id = ?');
mysqli_stmt_bind_param($stmt, 'ssi', $pc_name, $pc_description, $pc_id);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($ok) {
    header('Location: product_category_view.php?msg=updated');
    exit();
}

header('Location: product_category_edit.php?pc_id=' . $pc_id . '&error=' . urlencode('Unable to update category.'));
exit();
