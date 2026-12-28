<?php
require_once __DIR__ . '/session_init.php';
if (isset($_SESSION['user_id']))   {
    header("Location: profile.php") ;
} else {
    header("Location: auth/login.php");
}

exit();