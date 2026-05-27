<?php
session_start();
require_once '../config/db.php';

// Проверка: авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

// Проверка: админ ли это
if ($_SESSION['user_role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$movieId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($movieId > 0) {
    $stmt = $pdo->prepare("DELETE FROM movies WHERE id = ?");
    $stmt->execute([$movieId]);
}

header('Location: index.php');
exit;
?>