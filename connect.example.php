<?php
// Copy this file to connect.php and fill in your local MySQL / MariaDB credentials.
$cn = mysqli_connect("localhost", "YOUR_DB_USERNAME", "YOUR_DB_PASSWORD", "dairy_db");
if (!$cn) {
    die("Database connection failed.");
}
mysqli_set_charset($cn, "utf8mb4");
require_once __DIR__ . '/helpers.php';
