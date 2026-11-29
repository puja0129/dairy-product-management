<?php
require_once __DIR__ . '/connect.php';
$currentUser = require_user($cn);
$user_id = (int)$currentUser['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Feedback_master.php');
    exit();
}

if (!verify_csrf()) {
    header('Location: Feedback_master.php?error=' . urlencode('Invalid security token. Please try again.'));
    exit();
}

$feedback_message = trim((string)($_POST['feedback_message'] ?? ''));
$feedback_date = trim((string)($_POST['feedback_date'] ?? ''));

if ($feedback_message === '' || $feedback_date === '') {
    header('Location: Feedback_master.php?error=' . urlencode('Please enter your feedback message and date.'));
    exit();
}

if (str_len($feedback_message) > 150) {
    header('Location: Feedback_master.php?error=' . urlencode('Feedback message must not exceed 150 characters.'));
    exit();
}

if (!is_valid_ymd_date($feedback_date)) {
    header('Location: Feedback_master.php?error=' . urlencode('Please enter a valid feedback date.'));
    exit();
}

$stmt = mysqli_prepare($cn, 'INSERT INTO feedback_master (feedback_message, user_id, feedback_date) VALUES (?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'sis', $feedback_message, $user_id, $feedback_date);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($ok) {
    header('Location: thanks.php?type=feedback');
    exit();
}

header('Location: Feedback_master.php?error=' . urlencode('Error saving feedback. Please try again.'));
exit();
