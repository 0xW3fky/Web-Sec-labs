<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/session_check.php';

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile - BankSync</title>
</head>
<body>
    <h2>Welcome, <?= htmlspecialchars($user['username']) ?></h2>

    <table border="1" cellpadding="8">
        <tr>
            <td><strong>Username</strong></td>
            <td><?= htmlspecialchars($user['username']) ?></td>
        </tr>
        <tr>
            <td><strong>Email</strong></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
        </tr>
        <tr>
            <td><strong>Balance</strong></td>
            <td>$<?= htmlspecialchars($user['balance']) ?></td>
        </tr>
    </table>

    <br>
    <ul>
        <li><a href="change_email.php">Change Email</a></li>
        <li><a href="change_password.php">Change Password</a></li>
        <li><a href="transfer.php">Transfer Money</a></li>
        <li><a href="auth/logout.php">Logout</a></li>
    </ul>
</body>
</html>