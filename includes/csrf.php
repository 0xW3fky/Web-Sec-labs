<?php
function generate_csrf_token($pdo) {
    $token = bin2hex(random_bytes(32));
    $stmt = $pdo->prepare("INSERT INTO csrf_tokens (token) VALUES (?)");
    $stmt->execute([$token]);
    return $token;
    
}
function validate_csrf_token($pdo, $token) {
    if (empty($token)) {
        return false;
    }
    $stmt = $pdo->prepare("SELECT id FROM csrf_tokens WHERE token = ?");
    $stmt->execute([$token]);
    return $stmt->fetch() !== false;
}