<?php
require_once __DIR__ . '/connect.php';
require_user($cn);
header('Location: payment.php');
exit();
