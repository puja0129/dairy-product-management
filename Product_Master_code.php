<?php
require_once __DIR__ . '/connect.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    header('Location: Product_Master.php');
    exit();
}

$validated = validate_product_payload($cn, $_POST);
if ($validated['error'] !== null) {
    header('Location: Product_Master.php?error=' . urlencode($validated['error']));
    exit();
}
$data = $validated['data'];

$upload = handle_image_upload('prod_photo', '', true);
if ($upload['error'] !== null) {
    header('Location: Product_Master.php?error=' . urlencode($upload['error']));
    exit();
}

$prod_photo = $upload['path'];
$stmt = mysqli_prepare(
    $cn,
    'INSERT INTO product_master (p_name, p_description, pc_id, pb_id, p_mfgdate, p_expdate, prod_photo, p_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
);
mysqli_stmt_bind_param(
    $stmt,
    'ssiissss',
    $data['p_name'],
    $data['p_description'],
    $data['pc_id'],
    $data['pb_id'],
    $data['p_mfgdate'],
    $data['p_expdate'],
    $prod_photo,
    $data['p_price']
);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($ok) {
    header('Location: product_master_view.php?msg=saved');
    exit();
}

header('Location: Product_Master.php?error=' . urlencode('Unable to save product.'));
exit();
