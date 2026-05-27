<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SESSION['user_role'] !== 'admin') {
    header('Location: halls.php');
    exit;
}

$hallId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($hallId > 0) {
    $stmt = $pdo->prepare("DELETE FROM halls WHERE id = ?");
    $stmt->execute([$hallId]);
}

header('Location: halls.php');
exit;
?>