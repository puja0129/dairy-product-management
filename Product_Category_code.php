<?php
require_once __DIR__ . '/connect.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    header('Location: product_Category.php');
    exit();
}

$pc_name = trim((string)($_POST['pc_name'] ?? ''));
$pc_description = trim((string)($_POST['pc_description'] ?? ''));

if ($pc_name === '' || $pc_description === '') {
    header('Location: product_Category.php?error=' . urlencode('Category name and description are required.'));
    exit();
}

if (str_len($pc_name) > 50 || str_len($pc_description) > 2000) {
    header('Location: product_Category.php?error=' . urlencode('Category name (max 50) or description (max 2000) is too long.'));
    exit();
}

$stmt = mysqli_prepare($cn, 'INSERT INTO product_category (pc_name, pc_description) VALUES (?, ?)');
mysqli_stmt_bind_param($stmt, 'ss', $pc_name, $pc_description);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($ok) {
    header('Location: product_category_view.php?msg=saved');
    exit();
}

header('Location: product_Category.php?error=' . urlencode('Error saving category.'));
exit();
