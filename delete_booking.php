<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$bookingId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($bookingId > 0) {
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->execute([$bookingId, $_SESSION['user_id']]);
}

header('Location: cabinet.php');
exit;