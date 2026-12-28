<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/session_check.php';

$message = '';
if (isset($_GET['to']) && isset($_GET['amount'])) {
    $to_username = $_GET['to'];
    $amount = floatval($_GET['amount'])  ;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$to_username]);
    $recipient = $stmt->fetch();

    if (!$recipient) {
        $message = 'Recipient not found.';
    } elseif ($recipient['id'] == $_SESSION['user_id']) {
        $message = 'Cannot transfer to yourself.';
    } elseif ($amount <= 0) {
        $message = 'Invalid amount.';
    } else {
        $stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $sender = $stmt->fetch();

        if ($sender['balance'] < $amount) {
            $message = 'Insufficient balance.';
        } else {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
            $stmt->execute([$amount, $_SESSION['user_id']]);
            $stmt = $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
            $stmt->execute([$amount, $recipient['id']]);
            $pdo->commit();
            $message = "Transferred $$amount to {$recipient['username']} successfully.";
        }
    }
}

$stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$current_balance = $stmt->fetch()['balance'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Transfer Money - BankSync</title>
</head>
<body>
    <h2>Transfer Money</h2>
    <p>Your balance: $<?= htmlspecialchars($current_balance) ?></p>
    <?php if ($message): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="GET" action="transfer.php">
        <input type="text" name="to" placeholder="Recipient username" required><br>
        <input type="number" step="0.01" name="amount" placeholder="Amount" required><br>
        <button type="submit">Transfer</button>
    </form>

    <br><a href="profile.php">Back to Profile</a>
</body>
</html>