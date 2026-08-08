<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/session_check.php';

$url = $_GET['url'] ?? 'profile.php';
header("Location: $url");
exit();