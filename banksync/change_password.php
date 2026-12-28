<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/session_check.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw_body = file_get_contents('php://input');
    $data = json_decode($raw_body, true);

    if ($data === null || !isset($data['new_password'])) {
        $message = 'Invalid request format.';
    } elseif (strlen($data['new_password']) < 6) {
        $message = 'Password must be at least 6 character';
    } else {
        $new_hash = password_hash($data['new_password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$new_hash, $_SESSION['user_id']]);
        $message = 'Password updated successfuly';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Change Password - BankSync</title>
</head>
<body>
    <h2>Change Password</h2>
    <?php if ($message): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form id="pwForm">
        <input type="password" id="new_password" placeholder="New password" required><br>
        <button type="button" onclick="submitPasswordChange()">Update Password</button>

    </form>
    <script>
    function submitPasswordChange() {
        const newPassword = document.getElementById('new_password').value;
        fetch('change_password.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ new_password: newPassword })
        }).then(() => location.reload());
    }
    </script>

    <br><a href="profile.php">Back to Profile</a>
</body>


</html>