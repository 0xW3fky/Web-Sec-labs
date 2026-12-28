<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$username = htmlspecialchars($_SESSION['username']);//XSS protect 
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>VaultNotes - Dashboard</title>
</head>
<body>
    <h2>Welcome, <?= $username ?></h2>
    <a href="logout.php">Logout</a>

    <h3>Your Profile</h3>
    <div id="profile-section">Loading...</div>

    <h3>Your Notes</h3>
    <div id="notes-section">Loading...</div>

    <script src="dashboard.js"></script>
</body>
</html>