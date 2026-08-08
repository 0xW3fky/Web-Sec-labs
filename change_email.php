<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/session_check.php';
require_once __DIR__ . '/includes/csrf.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $new_email = $_POST['new_email'] ?? '';

    if (!validate_csrf_token($pdo, $token)) {
        $message = 'Invalid CSRF token.';
    } elseif (empty($new_email) || !filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Invalid email address.';
    } else {
        $stmt = $pdo->prepare("UPDATE users SET email = ? WHERE id = ?");
        $stmt->execute([$new_email, $_SESSION['user_id']]);
        $message = 'Email updated successfully.';
    }
}

$csrf_token = generate_csrf_token($pdo);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Change Email - BankSync</title>
</head>
<body>
    <h2>Change Email</h2>
    <?php if ($message): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="change_email.php">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
        <input type="email" name="new_email" placeholder="New email" required><br>
        <button type="submit">Update Email</button>
    </form>

    <br><a href="profile.php">Back to Profile</a>
</body>
</html>