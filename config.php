<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = "db";
$db_user = "root";
$db_pass = "root";
$db_name = "sqli_lab";

$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);

if (!$conn) {

die("Database connection failed: " . mysqli_connect_error());
}

?>