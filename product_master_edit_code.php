<?php
require_once __DIR__ . '/connect.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    header('Location: product_master_view.php');
    exit();
}

$p_id = isset($_POST['p_id']) ? (int)$_POST['p_id'] : 0;
if ($p_id <= 0) {
    header('Location: product_master_view.php');
    exit();
}

$validated = validate_product_payload($cn, $_POST);
if ($validated['error'] !== null) {
    header('Location: product_master_edit.php?p_id=' . $p_id . '&error=' . urlencode($validated['error']));
    exit();
}
$data = $validated['data'];

$stmtExisting = mysqli_prepare($cn, 'SELECT prod_photo FROM product_master WHERE p_id = ? LIMIT 1');
mysqli_stmt_bind_param($stmtExisting, 'i', $p_id);
mysqli_stmt_execute($stmtExisting);
$resExisting = mysqli_stmt_get_result($stmtExisting);
$existing = $resExisting ? mysqli_fetch_assoc($resExisting) : null;
mysqli_stmt_close($stmtExisting);

if (!$existing) {
    header('Location: product_master_view.php');
    exit();
}

$upload = handle_image_upload('prod_photo', (string)$existing['prod_photo'], false);
if ($upload['error'] !== null) {
    header('Location: product_master_edit.php?p_id=' . $p_id . '&error=' . urlencode($upload['error']));
    exit();
}

$prod_photo = $upload['path'];
$stmt = mysqli_prepare(
    $cn,
    'UPDATE product_master SET p_name = ?, p_description = ?, pc_id = ?, pb_id = ?, p_mfgdate = ?, p_expdate = ?, prod_photo = ?, p_price = ? WHERE p_id = ?'
);
mysqli_stmt_bind_param(
    $stmt,
    'ssiissssi',
    $data['p_name'],
    $data['p_description'],
    $data['pc_id'],
    $data['pb_id'],
    $data['p_mfgdate'],
    $data['p_expdate'],
    $prod_photo,
    $data['p_price'],
    $p_id
);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($ok) {
    header('Location: product_master_view.php?msg=updated');
    exit();
}

header('Location: product_master_edit.php?p_id=' . $p_id . '&error=' . urlencode('Unable to update product.'));
exit();
