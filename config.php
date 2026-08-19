<?php
session_start();

$dbFile = __DIR__ . '/db/store.sqlite';
$needsInit = !file_exists($dbFile);

$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($needsInit) {
    $sql = file_get_contents(__DIR__ . '/db/init.sql');
    $pdo->exec($sql);
    
}

function getSessionId() {
    return session_id();
    }