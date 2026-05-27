<?php
session_start();
require_once 'config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Пользователь не авторизован.'
    ]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$sessionId = isset($data['session_id']) ? (int)$data['session_id'] : 0;
$seatNumber = isset($data['seat_number']) ? (int)$data['seat_number'] : 0;

if ($sessionId <= 0 || $seatNumber <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Некорректные данные.'
    ]);
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM bookings WHERE session_id = ? AND seat_number = ?");
$stmt->execute([$sessionId, $seatNumber]);

if ($stmt->fetch()) {
    echo json_encode([
        'success' => false,
        'message' => 'Это место уже занято.'
    ]);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO bookings (user_id, session_id, seat_number) VALUES (?, ?, ?)");
$stmt->execute([$_SESSION['user_id'], $sessionId, $seatNumber]);

echo json_encode([
    'success' => true,
    'message' => 'Место успешно забронировано.'
]);