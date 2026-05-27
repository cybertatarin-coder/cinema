<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SESSION['user_role'] !== 'admin') {
    header('Location: sessions.php');
    exit;
}

$sessionId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($sessionId > 0) {
    $stmt = $pdo->prepare("DELETE FROM sessions WHERE id = ?");
    $stmt->execute([$sessionId]);
}

header('Location: sessions.php');
exit;
?>