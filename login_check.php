<?php
require_once __DIR__ . '/connect.php';
ensure_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

if (!verify_csrf()) {
    header('Location: login.php?error=' . urlencode('Invalid security token. Please try again.'));
    exit();
}

$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$usertype = trim((string)($_POST['usertype'] ?? ''));
$p_id = isset($_POST['p_id']) ? (int)$_POST['p_id'] : 0;
$pidQuery = $p_id > 0 ? '&p_id=' . $p_id : '';

if ($username === '' || $password === '') {
    header('Location: login.php?error=' . urlencode('Please enter both email and password.') . $pidQuery);
    exit();
}

if ($usertype === 'admin') {
    $stmt = mysqli_prepare($cn, 'SELECT admin_id, admin_email, admin_password FROM admin_login WHERE admin_email = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);

    if ($row && verify_password_compat($password, (string)$row['admin_password'])) {
        if (password_needs_rehash((string)$row['admin_password'], PASSWORD_DEFAULT)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $rehashStmt = mysqli_prepare($cn, 'UPDATE admin_login SET admin_password = ? WHERE admin_id = ?');
            if ($rehashStmt) {
                $adminId = (int)$row['admin_id'];
                mysqli_stmt_bind_param($rehashStmt, 'si', $newHash, $adminId);
                mysqli_stmt_execute($rehashStmt);
                mysqli_stmt_close($rehashStmt);
            }
        }
        session_regenerate_id(true);
        unset($_SESSION['r_username'], $_SESSION['r_password'], $_SESSION['user_id']);
        $_SESSION['username'] = $row['admin_email'];
        $_SESSION['admin_id'] = (int)$row['admin_id'];
        header('Location: admin_home.php');
        exit();
    }
    header('Location: login.php?error=' . urlencode('Invalid admin email or password.') . $pidQuery);
    exit();
} elseif ($usertype === 'user') {
    $stmt = mysqli_prepare($cn, 'SELECT user_id, user_email, user_password FROM user_master WHERE user_email = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);

    if ($row && verify_password_compat($password, (string)$row['user_password'])) {
        if (password_needs_rehash((string)$row['user_password'], PASSWORD_DEFAULT)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $rehashStmt = mysqli_prepare($cn, 'UPDATE user_master SET user_password = ? WHERE user_id = ?');
            if ($rehashStmt) {
                $uid = (int)$row['user_id'];
                mysqli_stmt_bind_param($rehashStmt, 'si', $newHash, $uid);
                mysqli_stmt_execute($rehashStmt);
                mysqli_stmt_close($rehashStmt);
            }
        }
        session_regenerate_id(true);
        unset($_SESSION['username'], $_SESSION['password'], $_SESSION['admin_id']);
        $_SESSION['r_username'] = $row['user_email'];
        $_SESSION['user_id'] = (int)$row['user_id'];

        if ($p_id > 0) {
            header('Location: r_view_product_detail.php?p_id=' . $p_id);
            exit();
        }
        header('Location: r_home.php');
        exit();
    }
    header('Location: login.php?error=' . urlencode('Invalid user email or password.') . $pidQuery);
    exit();
} else {
    header('Location: login.php?error=' . urlencode('Please select a user type.') . $pidQuery);
    exit();
}
