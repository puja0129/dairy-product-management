<?php
require_once __DIR__ . '/connect.php';
ensure_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: user_master.php');
    exit();
}

$p_id = isset($_POST['p_id']) ? (int)$_POST['p_id'] : 0;
$pidQuery = $p_id > 0 ? '&p_id=' . $p_id : '';

if (!verify_csrf()) {
    header('Location: user_master.php?error=' . urlencode('Invalid security token. Please try again.') . $pidQuery);
    exit();
}

$user_name = trim((string)($_POST['user_name'] ?? ''));
$user_address = trim((string)($_POST['user_address'] ?? ''));
$user_city = trim((string)($_POST['user_city'] ?? ''));
$user_pincode = trim((string)($_POST['user_pincode'] ?? ''));
$user_mobile = trim((string)($_POST['user_mobile'] ?? ''));
$user_email = strtolower(trim((string)($_POST['user_email'] ?? '')));
$user_password = (string)($_POST['user_password'] ?? '');

$_SESSION['reg_old'] = [
    'user_name' => $user_name,
    'user_address' => $user_address,
    'user_city' => $user_city,
    'user_pincode' => $user_pincode,
    'user_mobile' => $user_mobile,
    'user_email' => $user_email,
];

if (
    $user_name === '' || $user_address === '' || $user_city === '' ||
    $user_pincode === '' || $user_mobile === '' || $user_email === '' || $user_password === ''
) {
    header('Location: user_master.php?error=' . urlencode('All fields are required.') . $pidQuery);
    exit();
}

if (str_len($user_name) > 50 || str_len($user_address) > 150 || str_len($user_city) > 50 || str_len($user_email) > 50) {
    header('Location: user_master.php?error=' . urlencode('Input exceeds maximum allowed character length.') . $pidQuery);
    exit();
}

if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
    header('Location: user_master.php?error=' . urlencode('Please enter a valid email address.') . $pidQuery);
    exit();
}

if (!preg_match('/^[0-9]{6}$/', $user_pincode)) {
    header('Location: user_master.php?error=' . urlencode('Pincode must be 6 digits.') . $pidQuery);
    exit();
}

if (!preg_match('/^[0-9]{10}$/', $user_mobile)) {
    header('Location: user_master.php?error=' . urlencode('Mobile number must be 10 digits.') . $pidQuery);
    exit();
}

if (strlen($user_password) < 3 || strlen($user_password) > 72) {
    header('Location: user_master.php?error=' . urlencode('Password must be between 3 and 72 characters.') . $pidQuery);
    exit();
}

// Check duplicate email
$checkStmt = mysqli_prepare($cn, 'SELECT user_id FROM user_master WHERE user_email = ? LIMIT 1');
mysqli_stmt_bind_param($checkStmt, 's', $user_email);
mysqli_stmt_execute($checkStmt);
$checkRes = mysqli_stmt_get_result($checkStmt);
$exists = $checkRes && mysqli_num_rows($checkRes) > 0;
mysqli_stmt_close($checkStmt);

if ($exists) {
    header('Location: user_master.php?error=' . urlencode('An account with this email already exists.') . $pidQuery);
    exit();
}

$hashedPassword = password_hash($user_password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare(
    $cn,
    'INSERT INTO user_master (user_name, user_address, user_city, user_pincode, user_mobile, user_email, user_password) VALUES (?, ?, ?, ?, ?, ?, ?)'
);
mysqli_stmt_bind_param($stmt, 'sssssss', $user_name, $user_address, $user_city, $user_pincode, $user_mobile, $user_email, $hashedPassword);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($ok) {
    unset($_SESSION['reg_old']);
    header('Location: login.php?msg=registered' . $pidQuery);
    exit();
}

header('Location: user_master.php?error=' . urlencode('Unable to complete registration. Please try again.') . $pidQuery);
exit();
